<?php

namespace App\Services;

use App\Models\Report;
use App\Models\ReportImage;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ImageProcessingService
{
    /**
     * Validate and store images for a report, enforcing MIME, 1 MB max size, separate 1-15 quota, and EXIF stripping.
     *
     * @param  array<int, UploadedFile>  $files
     * @return list<ReportImage>
     */
    public function storeReportImages(Report $report, User $uploader, array $files, string $imageType): array
    {
        if (! in_array($imageType, ['initial', 'completion'], true)) {
            throw ValidationException::withMessages(['images' => 'Tipe foto tidak valid.']);
        }

        $maxQuota = $imageType === 'initial'
            ? (int) config('roadresq.photos.max_initial', 15)
            : (int) config('roadresq.photos.max_completion', 15);
        $maxBytes = (int) config('roadresq.photos.max_size_kb', 1024) * 1024;
        $allowedMimes = (array) config('roadresq.photos.allowed_mimes', ['image/jpeg', 'image/webp']);

        $existingCount = $report->images()->where('image_type', $imageType)->count();
        if ($existingCount + count($files) > $maxQuota) {
            $label = $imageType === 'initial' ? 'foto awal' : 'foto penyelesaian';
            throw ValidationException::withMessages([
                'images' => "Jumlah {$label} melebihi batas maksimal {$maxQuota} foto (saat ini sudah ada {$existingCount} foto).",
            ]);
        }

        $storedPaths = [];
        $created = [];

        try {
            foreach ($files as $idx => $file) {
                if (! $file instanceof UploadedFile || ! $file->isValid()) {
                    throw ValidationException::withMessages([
                        'images' => 'Salah satu berkas foto tidak valid atau gagal diunggah.',
                    ]);
                }

                if ($file->getSize() > $maxBytes) {
                    throw ValidationException::withMessages([
                        'images' => 'Ukuran setiap foto maksimal 1 MB.',
                    ]);
                }

                $realPath = $file->getRealPath();
                $detectedMime = $realPath ? (new \finfo(FILEINFO_MIME_TYPE))->file($realPath) : null;

                if (! in_array($detectedMime, $allowedMimes, true)) {
                    throw ValidationException::withMessages([
                        'images' => 'Format foto hanya boleh JPEG atau WebP (diperiksa berdasarkan isi berkas).',
                    ]);
                }

                // Strip EXIF metadata by re-encoding via PHP GD
                [$cleanBinary, $extension] = $this->stripExifAndEncode($realPath, $detectedMime);

                // Ensure re-encoded file still respects <= 1 MB
                if (strlen($cleanBinary) > $maxBytes) {
                    [$cleanBinary, $extension] = $this->stripExifAndEncode($realPath, $detectedMime, 75);
                }

                $filename = Str::uuid()->toString().'.'.$extension;
                $relativePath = "reports/{$report->id}/{$imageType}/{$filename}";

                Storage::disk('public')->put($relativePath, $cleanBinary);
                $storedPaths[] = $relativePath;

                $created[] = ReportImage::create([
                    'report_id' => $report->id,
                    'uploaded_by' => $uploader->id,
                    'image_type' => $imageType,
                    'file_path' => $relativePath,
                    'mime_type' => $detectedMime,
                    'file_size' => strlen($cleanBinary),
                    'uploaded_at' => now(),
                ]);
            }
        } catch (\Throwable $e) {
            foreach ($storedPaths as $path) {
                Storage::disk('public')->delete($path);
            }
            throw $e;
        }

        return $created;
    }

    /**
     * Re-encode JPEG/WebP with GD to strip EXIF metadata completely.
     *
     * @return array{0: string, 1: string}
     */
    private function stripExifAndEncode(string $realPath, string $mime, int $quality = 85): array
    {
        if ($mime === 'image/jpeg') {
            $image = @imagecreatefromjpeg($realPath);
            if ($image === false) {
                throw ValidationException::withMessages(['images' => 'Berkas JPEG rusak atau tidak dapat diproses.']);
            }

            // Correct orientation if EXIF orientation tag exists before stripping
            if (function_exists('exif_read_data')) {
                $exif = @exif_read_data($realPath);
                $orientation = $exif['Orientation'] ?? null;
                $image = match ($orientation) {
                    3 => imagerotate($image, 180, 0),
                    6 => imagerotate($image, -90, 0),
                    8 => imagerotate($image, 90, 0),
                    default => $image,
                };
            }

            ob_start();
            imagejpeg($image, null, $quality);
            $binary = (string) ob_get_clean();
            imagedestroy($image);

            return [$binary, 'jpg'];
        }

        $image = @imagecreatefromwebp($realPath);
        if ($image === false) {
            throw ValidationException::withMessages(['images' => 'Berkas WebP rusak atau tidak dapat diproses.']);
        }

        imagepalettetotruecolor($image);
        imagealphablending($image, true);
        imagesavealpha($image, true);

        ob_start();
        imagewebp($image, null, $quality);
        $binary = (string) ob_get_clean();
        imagedestroy($image);

        return [$binary, 'webp'];
    }
}
