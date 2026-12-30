<x-filament-widgets::widget>
    @php
        $user = auth()->user();
        $roleLabel = str_replace('_', ' ', strtoupper($user?->role ?? 'PENGGUNA'));
        $unitLabel = $user?->posyandu?->nama
            ? 'Posyandu ' . $user->posyandu->nama
            : ($user?->puskesmas?->nama_puskesmas ?? '');
    @endphp

    <div x-data="{ showRoleInfo: false }" class="flex flex-col gap-3">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2.5">
                <p class="text-sm font-semibold" style="color: #5B5B6E;">
                    Halo, <span class="font-bold" style="color: #181822;">{{ $user?->name }}</span>
                </p>

                <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-bold" style="background-color: #FFD6E0; color: #181822;">
                    <span class="w-1.5 h-1.5 rounded-full" style="background-color: #181822;"></span>
                    Sistem Aktif
                </span>

                <button
                    type="button"
                    @click="showRoleInfo = !showRoleInfo"
                    aria-label="Informasi hak akses"
                    title="Informasi hak akses"
                    class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-white border transition hover:bg-[#FFF0F3]"
                    style="border-color: #EFE9EC; color: #5B5B6E;"
                >
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">info</span>
                </button>
            </div>

            @if($unitLabel)
                <span class="inline-flex items-center gap-1.5 rounded-full bg-white border px-3 py-1 text-xs font-bold" style="border-color: #EFE9EC; color: #181822;">
                    <span class="material-symbols-outlined text-[15px]" style="color: #FF8FAB;">verified_user</span>
                    {{ $roleLabel }} • {{ $unitLabel }}
                </span>
            @endif
        </div>

        {{-- Collapsible Role Info Detail --}}
        <div
            x-show="showRoleInfo"
            x-collapse
            x-cloak
            class="rounded-[20px] bg-white border p-4 text-xs sm:text-sm"
            style="border-color: #EFE9EC; box-shadow: 0 8px 24px -6px rgba(24, 24, 34, 0.05);"
        >
            <div class="flex items-center justify-between mb-2">
                <span class="font-bold" style="color: #181822; font-family: 'Poppins', sans-serif;">
                    Informasi Hak Akses ({{ $roleLabel }})
                </span>
                <button type="button" @click="showRoleInfo = false" class="text-xs font-bold hover:underline" style="color: #FF8FAB;">
                    Tutup
                </button>
            </div>
            <ul class="list-disc pl-5 space-y-1" style="color: #5B5B6E;">
                @if($user?->role === 'super_admin')
                    <li><strong>Akses Penuh Master Data:</strong> Mengelola data wilayah (Kecamatan, Desa), Puskesmas, dan akun Admin Puskesmas.</li>
                    <li><strong>Pemantauan:</strong> Melihat seluruh data posyandu dan pasien dari semua puskesmas (Read-Only).</li>
                @elseif($user?->role === 'admin_puskesmas')
                    <li><strong>Kelola Wilayah Kerja & Kader:</strong> CRUD data Posyandu dan akun Kader di lingkup puskesmas Anda.</li>
                    <li><strong>Koreksi Data:</strong> Melihat, mengedit, dan mengoreksi data pemeriksaan dan pasien yang diinput kader.</li>
                @elseif($user?->role === 'kader')
                    <li><strong>Input Data:</strong> Menambah data pasien dan pemeriksaan untuk posyandu Anda.</li>
                    <li><strong>Koreksi Terbatas:</strong> Edit data sendiri dalam batas waktu 24 jam sejak diinput.</li>
                @else
                    <li>Peran Anda belum dikonfigurasi. Silakan hubungi administrator.</li>
                @endif
            </ul>
        </div>
    </div>
</x-filament-widgets::widget>
