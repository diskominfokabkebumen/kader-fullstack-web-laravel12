<x-filament-widgets::widget>
    <div class="kp-bento-grid">

        {{-- Card 1: Featured Soft Pink Blush (#FFD6E0) — Total Ibu Hamil --}}
        <article class="kp-bento-card kp-col-5 kp-card-blush">
            <div class="kp-bento-deco" aria-hidden="true"></div>
            <div class="flex items-center gap-4 relative z-10">
                <div class="w-12 h-12 rounded-full flex items-center justify-center shrink-0" style="background-color: #181822; color: #FF8FAB; box-shadow: 0 6px 16px rgba(24, 24, 34, 0.18);">
                    <span class="material-symbols-outlined text-[22px]" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">favorite</span>
                </div>
                <div>
                    <p class="kp-bento-label">Total Ibu Hamil</p>
                    <p class="kp-bento-number">{{ $totalIbuHamil }}</p>
                </div>
            </div>
            <div class="relative z-10">
                <span class="kp-pill-chip">
                    <span class="w-2 h-2 rounded-full" style="background-color: #FF6B6B;"></span>
                    Risiko Tinggi: {{ $bumilRistiBulanIni }}
                </span>
            </div>
        </article>

        {{-- Card 2: Soft Butter Yellow (#FFF0CE) — Total Balita --}}
        <article class="kp-bento-card kp-col-4 kp-card-butter">
            <div class="kp-bento-deco" aria-hidden="true"></div>
            <div class="flex items-center gap-4 relative z-10">
                <div class="w-12 h-12 rounded-full bg-white flex items-center justify-center shrink-0 shadow-sm" style="color: #181822;">
                    <span class="material-symbols-outlined text-[22px]" aria-hidden="true">child_care</span>
                </div>
                <div>
                    <p class="kp-bento-label">Total Balita (0-5 Thn)</p>
                    <p class="kp-bento-number">{{ $totalBalita }}</p>
                </div>
            </div>
            <div class="relative z-10">
                <span class="kp-pill-chip">
                    <span class="w-2 h-2 rounded-full" style="background-color: #FFC93C;"></span>
                    Stunting: {{ $stuntingBulanIni }}
                </span>
            </div>
        </article>

        {{-- Card 3: Soft Lavender (#EFE3FF) — Total Lansia --}}
        <article class="kp-bento-card kp-col-3 kp-card-lavender">
            <div class="kp-bento-deco" aria-hidden="true"></div>
            <div class="flex items-center gap-4 relative z-10">
                <div class="w-12 h-12 rounded-full bg-white flex items-center justify-center shrink-0 shadow-sm" style="color: #181822;">
                    <span class="material-symbols-outlined text-[22px]" aria-hidden="true">elderly</span>
                </div>
                <div>
                    <p class="kp-bento-label">Total Lansia (60+ Thn)</p>
                    <p class="kp-bento-number">{{ $totalLansia }}</p>
                </div>
            </div>
            <div class="relative z-10">
                <span class="kp-pill-chip">
                    <span class="w-2 h-2 rounded-full" style="background-color: #C9A9E9;"></span>
                    Risiko PTM: {{ $lansiaRistiBulanIni }}
                </span>
            </div>
        </article>

        {{-- Card 4: Soft Blush Tint (#FFF0F3) — Total Posyandu --}}
        <article class="kp-bento-card kp-col-4 kp-card-blush-tint">
            <div class="flex items-start justify-between gap-4 relative z-10">
                <div>
                    <p class="kp-bento-label">Total Posyandu</p>
                    <p class="kp-bento-number mt-1">{{ $totalPosyandu }}</p>
                </div>
                <a
                    href="{{ \App\Filament\Resources\PosyanduResource::getUrl('index') }}"
                    aria-label="Lihat daftar posyandu"
                    class="inline-flex items-center justify-center w-10 h-10 rounded-full text-white shrink-0 transition-transform hover:scale-105"
                    style="background-color: #181822; box-shadow: 0 6px 14px rgba(24, 24, 34, 0.2);"
                >
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_outward</span>
                </a>
            </div>
            <div class="relative z-10">
                <span class="kp-pill-chip">Wilayah kerja aktif</span>
            </div>
        </article>

        {{-- Card 5: Soft Peach (#FFE8E0) — Pemeriksaan Bulan Ini --}}
        <article class="kp-bento-card kp-col-4 kp-card-peach">
            <div class="kp-bento-deco" aria-hidden="true"></div>
            <div class="flex items-start justify-between gap-4 relative z-10">
                <div>
                    <p class="kp-bento-label">Pemeriksaan Bulan Ini</p>
                    <p class="kp-bento-number mt-1">{{ $pemeriksaanBulanIni }}</p>
                </div>
                <div class="w-10 h-10 rounded-full bg-white flex items-center justify-center shrink-0 shadow-sm" style="color: #181822;">
                    <span class="material-symbols-outlined text-[19px]" aria-hidden="true">event_available</span>
                </div>
            </div>
            <div class="relative z-10">
                <span class="kp-pill-chip">Seluruh siklus hidup</span>
            </div>
        </article>

        {{-- Card 6: Soft Mint (#DFF5EC) — Digitalisasi QR KIA --}}
        <article class="kp-bento-card kp-col-4 kp-card-mint">
            <div class="kp-bento-deco" aria-hidden="true"></div>
            <div class="flex items-start justify-between gap-4 relative z-10">
                <div>
                    <p class="kp-bento-label">Digitalisasi QR KIA</p>
                    <p class="kp-bento-number mt-1">{{ $persenDigital }}%</p>
                </div>
                <div class="w-10 h-10 rounded-full bg-white flex items-center justify-center shrink-0 shadow-sm" style="color: #181822;">
                    <span class="material-symbols-outlined text-[19px]" aria-hidden="true">qr_code_2</span>
                </div>
            </div>
            <div class="flex flex-col gap-1.5 relative z-10">
                <div class="w-full h-2.5 rounded-full bg-white/85 overflow-hidden" role="progressbar" aria-valuenow="{{ $persenDigital }}" aria-valuemin="0" aria-valuemax="100">
                    <div class="h-full rounded-full" style="width: {{ $persenDigital }}%; background-color: #181822;"></div>
                </div>
                <p class="text-xs font-bold tabular-nums" style="color: #181822; opacity: 0.85;">
                    {{ $totalDigital }}/{{ $totalPasien }} pasien terdigitalisasi
                </p>
            </div>
        </article>

    </div>
</x-filament-widgets::widget>
