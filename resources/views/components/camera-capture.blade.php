@props([
    'name' => 'photo',
    'label' => 'Foto Dokumentasi',
    'watermarkLabel' => 'ASETRA SMKN 3 PALU',
    'multiple' => false,
    'required' => false,
])

@php
    $userName = auth()->user()?->name ?? 'Petugas';
    $inputId = 'cam_' . preg_replace('/[^a-zA-Z0-9_]/', '_', $name) . '_' . uniqid();
@endphp

<div x-data="{
        previews: [],
        processing: false,
        userName: @js($userName),
        wmLabel: @js($watermarkLabel),
        isMultiple: @js($multiple),
        async handleFiles(event) {
            const files = Array.from(event.target.files || []);
            if (!files.length) return;
            this.processing = true;

            try {
                const dt = new DataTransfer();
                if (this.isMultiple && this.$refs.hiddenInput.files?.length) {
                    for (const existing of this.$refs.hiddenInput.files) {
                        dt.items.add(existing);
                    }
                } else {
                    this.revokePreviews();
                    this.previews = [];
                }

                for (const file of files) {
                    const processedFile = await this.compressAndWatermark(file);
                    dt.items.add(processedFile);
                    this.previews.push(URL.createObjectURL(processedFile));
                }

                this.$refs.hiddenInput.files = dt.files;
                this.$refs.hiddenInput.dispatchEvent(new Event('change', { bubbles: true }));
            } finally {
                this.processing = false;
                event.target.value = '';
            }
        },
        revokePreviews() {
            for (const url of this.previews) {
                if (typeof url === 'string' && url.startsWith('blob:')) {
                    URL.revokeObjectURL(url);
                }
            }
        },
        clearAll() {
            const dt = new DataTransfer();
            this.$refs.hiddenInput.files = dt.files;
            this.revokePreviews();
            this.previews = [];
        },
        compressAndWatermark(file) {
            return new Promise((resolve) => {
                const reader = new FileReader();
                reader.onload = (e) => {
                    const img = new Image();
                    img.onload = () => {
                        const maxW = 1280;
                        let w = img.width;
                        let h = img.height;
                        if (w > maxW) {
                            h = Math.round((h / w) * maxW);
                            w = maxW;
                        }
                        const canvas = document.createElement('canvas');
                        canvas.width = w;
                        canvas.height = h;
                        const ctx = canvas.getContext('2d');
                        ctx.drawImage(img, 0, 0, w, h);

                        // Subtle watermark bar
                        const now = new Date();
                        const pad = (n) => String(n).padStart(2, '0');
                        const stamp = `${pad(now.getDate())}/${pad(now.getMonth()+1)}/${now.getFullYear()} ${pad(now.getHours())}:${pad(now.getMinutes())}`;
                        const text = `${stamp} | Petugas: ${this.userName} | ${this.wmLabel}`;
                        const barH = Math.max(26, Math.round(h * 0.045));
                        ctx.fillStyle = 'rgba(15, 23, 42, 0.72)';
                        ctx.fillRect(0, h - barH, w, barH);
                        ctx.fillStyle = '#ffffff';
                        ctx.font = `bold ${Math.max(11, Math.round(barH * 0.48))}px sans-serif`;
                        ctx.textBaseline = 'middle';
                        ctx.fillText(text, 12, h - barH / 2);

                        canvas.toBlob((blob) => {
                            if (!blob) {
                                resolve(file);
                                return;
                            }
                            const outName = file.name.replace(/\.[^.]+$/, '') + '.jpg';
                            resolve(new File([blob], outName, { type: 'image/jpeg', lastModified: Date.now() }));
                        }, 'image/jpeg', 0.75);
                    };
                    img.onerror = () => resolve(file);
                    img.src = e.target.result;
                };
                reader.onerror = () => resolve(file);
                reader.readAsDataURL(file);
            });
        }
    }"
    class="space-y-2">

    <input type="hidden" name="client_watermarked" :value="previews.length > 0 ? '1' : '0'">
    <input
        type="file"
        x-ref="hiddenInput"
        name="{{ $name }}"
        accept="image/*"
        @if($multiple) multiple @endif
        @if($required) required @endif
        class="sr-only"
        {{ $attributes->except(['class']) }}
    >

    <div class="flex flex-wrap items-center gap-2">
        <label class="inline-flex items-center gap-1.5 px-3 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-lg cursor-pointer transition shadow-sm">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            <span>Ambil Foto Langsung (Kamera)</span>
            <input type="file" accept="image/*" capture="environment" class="hidden" @change="handleFiles($event)">
        </label>

        <label class="inline-flex items-center gap-1.5 px-3 py-2 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-200 text-xs font-semibold rounded-lg cursor-pointer transition">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            <span>Pilih dari Galeri</span>
            <input type="file" accept="image/*" @if($multiple) multiple @endif class="hidden" @change="handleFiles($event)">
        </label>

        <template x-if="previews.length > 0">
            <button type="button" @click="clearAll()" class="text-xs text-rose-600 hover:underline font-medium">
                Hapus Foto
            </button>
        </template>

        <span x-show="processing" x-cloak class="text-xs text-blue-600 font-medium">Mengompresi & memberi watermark...</span>
    </div>

    <div x-show="previews.length > 0" x-cloak class="flex flex-wrap gap-2 pt-1">
        <template x-for="(src, idx) in previews" :key="idx">
            <img :src="src" alt="Pratinjau Foto" class="h-20 w-28 object-cover rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm">
        </template>
    </div>
</div>
