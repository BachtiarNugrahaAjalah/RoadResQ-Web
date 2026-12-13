@if(session('success'))
    <div data-flash data-flash-duration="4000" class="mb-6 rounded-2xl border border-emerald-200 border-l-4 border-l-emerald-500 bg-emerald-50/90 px-4 py-3.5 text-sm text-emerald-900 shadow-xs flex items-start justify-between gap-3 transition-all duration-300 ease-out">
        <div class="flex items-start gap-2.5">
            <svg class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <div class="leading-relaxed">{{ session('success') }}</div>
        </div>
        <button type="button" onclick="this.closest('[data-flash]').remove()" class="p-1 rounded-lg text-emerald-600 hover:bg-emerald-100 transition cursor-pointer" aria-label="Tutup">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>
@endif

@if(session('error'))
    <div data-flash data-flash-duration="5000" class="mb-6 rounded-2xl border border-rose-200 border-l-4 border-l-rose-500 bg-rose-50/90 px-4 py-3.5 text-sm text-rose-900 shadow-xs flex items-start justify-between gap-3 transition-all duration-300 ease-out">
        <div class="flex items-start gap-2.5">
            <svg class="w-5 h-5 text-rose-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/>
            </svg>
            <div class="leading-relaxed">{{ session('error') }}</div>
        </div>
        <button type="button" onclick="this.closest('[data-flash]').remove()" class="p-1 rounded-lg text-rose-600 hover:bg-rose-100 transition cursor-pointer" aria-label="Tutup">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>
@endif

@if($errors->any())
    <div data-alert-box class="mb-6 rounded-2xl border border-rose-200 border-l-4 border-l-rose-500 bg-rose-50/90 px-4 py-3.5 text-sm text-rose-900 shadow-xs flex items-start justify-between gap-3 transition-all duration-300 ease-out">
        <div class="flex items-start gap-2.5">
            <svg class="w-5 h-5 text-rose-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/>
            </svg>
            <div>
                <p class="font-semibold mb-1">Terdapat kesalahan pada input:</p>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
        <button type="button" onclick="this.closest('[data-alert-box]').remove()" class="p-1 rounded-lg text-rose-600 hover:bg-rose-100 transition cursor-pointer" aria-label="Tutup">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>
@endif
