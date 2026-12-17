<x-app-layout>
    @section('page_title', 'Galeri Dokumentasi Terstruktur')

    <div class="space-y-6" x-data="{ activePhoto: null }">
        <x-admin-header
            eyebrow="Manajemen Admin · Galeri Dokumentasi"
            title="Galeri Foto Dokumentasi Sarpras"
            subtitle="Arsip foto bukti nota pengadaan, saldo awal, dan pembaruan kondisi aset tersusun otomatis berdasarkan tahun, kategori, dan ruangan.">
            <x-slot:actions>
                <a href="{{ route('gallery.download-zip', request()->query()) }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 bg-sky-500 hover:bg-sky-400 text-slate-950 rounded-xl text-xs font-bold shadow-sm transition active:scale-95">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    Unduh Folder Terpilih (.ZIP)
                </a>
            </x-slot:actions>
        </x-admin-header>

        {{-- Filters --}}
        <div class="bg-white dark:bg-slate-900 shadow-sm rounded-2xl p-5 border border-slate-200/80 dark:border-slate-800">
            <form action="{{ route('gallery.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul, folder, barang..."
                       class="px-3 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-sm bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white placeholder-slate-400 focus:ring-2 focus:ring-sky-500 focus:border-sky-500">

                <select name="year" class="px-3 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-sm bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-sky-500 focus:border-sky-500">
                    <option value="">Semua Tahun</option>
                    @foreach($years as $year)
                        <option value="{{ $year }}" @selected(request('year') == $year)>{{ $year }}</option>
                    @endforeach
                </select>

                <select name="category" class="px-3 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-sm bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-sky-500 focus:border-sky-500">
                    <option value="">Semua Aktivitas</option>
                    @foreach(\App\Models\MediaGallery::CATEGORIES as $key => $label)
                        <option value="{{ $key }}" @selected(request('category') === $key)>{{ $label }}</option>
                    @endforeach
                </select>

                <select name="captured_by" class="px-3 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-sm bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-sky-500 focus:border-sky-500">
                    <option value="">Semua Petugas</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}" @selected(request('captured_by') == $user->id)>{{ $user->name }}</option>
                    @endforeach
                </select>

                <select name="funding_source_id" class="px-3 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-sm bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-sky-500 focus:border-sky-500">
                    <option value="">Semua Sumber Dana</option>
                    @foreach($fundingSources as $fs)
                        <option value="{{ $fs->id }}" @selected(request('funding_source_id') == $fs->id)>{{ $fs->name }}</option>
                    @endforeach
                </select>

                <div class="flex justify-end gap-2">
                    @if(request()->anyFilled(['search', 'year', 'category', 'captured_by', 'funding_source_id', 'location_id']))
                        <a href="{{ route('gallery.index') }}" class="px-3.5 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-semibold text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 flex items-center transition">
                            Reset
                        </a>
                    @endif
                    <button type="submit" class="flex-1 sm:flex-none px-5 py-2 bg-sky-600 text-white rounded-xl text-xs font-semibold hover:bg-sky-700 shadow-sm transition">
                        Filter
                    </button>
                </div>
            </form>
        </div>

        {{-- Photo Grid --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
            @forelse($photos as $photo)
                @php
                    $meta = [
                        'title' => $photo->title,
                        'url' => asset($photo->file_path),
                        'folder' => $photo->folder_path,
                        'category' => \App\Models\MediaGallery::CATEGORIES[$photo->category] ?? $photo->category,
                        'capturer' => $photo->capturer?->name ?? '-',
                        'taken_at' => $photo->taken_at?->format('d/m/Y H:i'),
                        'item' => $photo->item?->name ?? '-',
                        'funding' => $photo->fundingSource?->name ?? '-',
                        'location' => $photo->location?->name ?? '-',
                        'notes' => $photo->notes ?? '-',
                    ];
                @endphp
                <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200/80 dark:border-slate-800 overflow-hidden flex flex-col hover:border-sky-300 dark:hover:border-sky-700 transition">
                    <button type="button" @click="activePhoto = @js($meta)" aria-label="Perbesar {{ $photo->title }}" class="relative aspect-video bg-slate-100 dark:bg-slate-950 overflow-hidden group">
                        <img src="{{ asset($photo->file_path) }}" alt="{{ $photo->title }}" loading="lazy" decoding="async" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        <span class="absolute top-2.5 left-2.5 px-2.5 py-0.5 text-[10px] font-bold rounded-md bg-[#0B1120]/85 text-white border border-white/15">
                            {{ \App\Models\MediaGallery::CATEGORIES[$photo->category] ?? $photo->category }}
                        </span>
                    </button>
                    <div class="p-4 flex-1 flex flex-col justify-between space-y-2.5">
                        <div>
                            <h3 class="text-sm font-bold text-slate-900 dark:text-white line-clamp-1">{{ $photo->title }}</h3>
                            <p class="text-[11px] font-mono text-slate-400 truncate mt-0.5" title="{{ $photo->folder_path }}">{{ $photo->folder_path }}</p>
                        </div>
                        <div class="text-xs text-slate-500 dark:text-slate-400 space-y-0.5 border-t border-slate-100 dark:border-slate-800 pt-2.5">
                            <p>Petugas: <span class="font-semibold text-slate-700 dark:text-slate-200">{{ $photo->capturer?->name ?? '-' }}</span></p>
                            <p>Waktu: {{ $photo->taken_at?->format('d M Y, H:i') }}</p>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800">
                    <x-empty-state title="Belum ada foto dokumentasi" description="Foto bukti nota pengadaan, saldo awal, dan kondisi rusak akan tersusun otomatis di sini." />
                </div>
            @endforelse
        </div>

        @if($photos->hasPages())
            <div>{{ $photos->links() }}</div>
        @endif

        {{-- Lightbox Modal --}}
        <div x-show="activePhoto" x-cloak @keydown.escape.window="activePhoto = null" role="dialog" aria-modal="true" aria-label="Pratinjau foto dokumentasi" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/80 backdrop-blur-sm p-4" @click.self="activePhoto = null">
            <div class="bg-white dark:bg-slate-900 rounded-2xl max-w-3xl w-full overflow-hidden shadow-2xl border border-slate-200 dark:border-slate-800" x-show="activePhoto">
                <div class="flex items-center justify-between px-5 py-3.5 border-b border-slate-200 dark:border-slate-800">
                    <h3 class="font-bold text-slate-900 dark:text-white" x-text="activePhoto?.title"></h3>
                    <button type="button" @click="activePhoto = null" aria-label="Tutup pratinjau foto" class="min-h-[40px] px-3 inline-flex items-center justify-center rounded-xl text-xs font-semibold text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition">Tutup</button>
                </div>
                <div class="bg-slate-950 flex items-center justify-center max-h-[60vh]">
                    <img :src="activePhoto?.url" :alt="activePhoto?.title" class="max-h-[60vh] w-auto object-contain">
                </div>
                <div class="p-5 grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs text-slate-600 dark:text-slate-300">
                    <div><span class="font-semibold text-slate-900 dark:text-white">Aktivitas:</span> <span x-text="activePhoto?.category"></span></div>
                    <div><span class="font-semibold text-slate-900 dark:text-white">Petugas Pemotret:</span> <span x-text="activePhoto?.capturer"></span></div>
                    <div><span class="font-semibold text-slate-900 dark:text-white">Waktu Foto:</span> <span x-text="activePhoto?.taken_at"></span></div>
                    <div><span class="font-semibold text-slate-900 dark:text-white">Sumber Dana:</span> <span x-text="activePhoto?.funding"></span></div>
                    <div><span class="font-semibold text-slate-900 dark:text-white">Ruangan:</span> <span x-text="activePhoto?.location"></span></div>
                    <div><span class="font-semibold text-slate-900 dark:text-white">Barang:</span> <span x-text="activePhoto?.item"></span></div>
                    <div class="sm:col-span-2"><span class="font-semibold text-slate-900 dark:text-white">Path Folder:</span> <code class="font-mono text-sky-600 dark:text-sky-400" x-text="activePhoto?.folder"></code></div>
                    <div class="sm:col-span-2"><span class="font-semibold text-slate-900 dark:text-white">Catatan:</span> <span x-text="activePhoto?.notes"></span></div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
