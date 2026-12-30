<x-filament-widgets::widget>
    <x-filament::section>
        <x-slot name="heading">
            Informasi Hak Akses Anda
        </x-slot>

        <div class="text-sm">
            <p class="mb-2">Saat ini Anda login sebagai: 
                <span class="font-bold px-2 py-1 bg-primary-100 text-primary-700 rounded-md">
                    {{ str_replace('_', ' ', strtoupper(auth()->user()->role ?? 'TIDAK DIKETAHUI')) }}
                </span>
                @if(auth()->user()->puskesmas_id)
                    <span class="ml-2 text-gray-500 font-medium">di {{ auth()->user()->puskesmas->nama_puskesmas ?? 'Puskesmas' }}</span>
                @endif
                @if(auth()->user()->posyandu_id)
                    <span class="ml-1 text-gray-500 font-medium">| Posyandu {{ auth()->user()->posyandu->nama ?? '' }}</span>
                @endif
            </p>

            <ul class="list-disc pl-5 mt-4 space-y-1 text-gray-600">
                @if(auth()->user()->role === 'super_admin')
                    <li><strong>Akses Penuh Master Data:</strong> Mengelola data wilayah (Kecamatan, Desa) dan Puskesmas.</li>
                    <li><strong>Kelola Admin:</strong> Dapat membuat dan mengelola akun Admin Puskesmas.</li>
                    <li><strong>Pemantauan:</strong> Dapat melihat semua data posyandu dan pasien dari seluruh puskesmas (Read-Only).</li>
                    <li><strong>Pembatasan:</strong> Tidak dapat menambah atau mengedit data transaksional (seperti pemeriksaan kader) secara langsung.</li>
                @elseif(auth()->user()->role === 'admin_puskesmas')
                    <li><strong>Kelola Wilayah Kerja:</strong> Memiliki hak CRUD untuk data Posyandu di lingkup puskesmas Anda.</li>
                    <li><strong>Kelola Kader:</strong> Dapat membuat dan mengelola akun Kader yang bernaung di puskesmas Anda.</li>
                    <li><strong>Koreksi Data:</strong> Dapat melihat, mengedit, dan menghapus (koreksi) data pemeriksaan dan balita yang diinput kader Anda.</li>
                    <li><strong>Pembatasan:</strong> Tidak dapat mengubah master data wilayah atau melihat data milik puskesmas lain.</li>
                @elseif(auth()->user()->role === 'kader')
                    <li><strong>Input Data:</strong> Dapat menambah data pemeriksaan, pasien, balita, dll untuk posyandu Anda.</li>
                    <li><strong>Koreksi Terbatas:</strong> Anda hanya dapat mengedit data Anda sendiri, dan hanya dalam batas waktu <strong>24 jam</strong> sejak data diinput.</li>
                    <li><strong>Pembatasan:</strong> Tidak dapat menghapus data sama sekali (hapus harus melalui admin puskesmas).</li>
                @else
                    <li>Peran Anda belum dikonfigurasi. Silakan hubungi administrator.</li>
                @endif
            </ul>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
