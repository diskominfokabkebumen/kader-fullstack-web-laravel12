Brand Guidelines — Web dan Aplikasi Kader+
Dokumen ini jadi acuan konsisten untuk semua tampilan aplikasi (web admin dinas, web admin puskesmas, dan aplikasi kader di lapangan). Taruh file ini di root project, lalu instruksikan AI coding tool (Antigravity/dsb) untuk selalu mengikuti pedoman ini setiap membuat atau mengubah komponen UI.

1. Identitas & Kesan Merek
Kesan yang ingin dibangun: ceria, hangat, ramah anak & ibu, gampang didekati, tapi tetap kredibel sebagai aplikasi kesehatan.
Kata kunci desain: ceria · lembut · gemes · eye-catching · bersahabat
Hindari kesan: kaku, terlalu formal/korporat, medis-dingin (seperti aplikasi rumah sakit yang serius).

2. Palet Warna
Dominan soft pink, dipadukan warna pendukung ceria agar tetap hidup dan tidak monoton.
Warna Primer
Nama	Hex	Penggunaan
Pink Utama	#FF8FAB	Warna utama brand, tombol utama, header
Pink Muda	#FFD6E0	Background section, card, area lembut
Pink Pucat	#FFF0F3	Background halaman/base
Warna Sekunder / Aksen Ceria
Nama	Hex	Penggunaan
Kuning Hangat	#FFD93D	Aksen, badge, ilustrasi pendukung
Peach	#FFB4A2	Aksen sekunder, hover state
Ungu Lavender	#C9A9E9	Variasi elemen dekoratif, ilustrasi
Mint Lembut	#A8E6CF	Kontras penyegar, elemen sukses ringan
Warna Status (tetap harus jelas walau tema ceria)
Status	Hex	Catatan
Normal / Baik	#6BCB77	Hijau lembut, bukan hijau tua medis
Perhatian / Waspada	#FFC93C	Kuning, jangan pakai merah cerah biasa
Butuh Tindakan / Bahaya	#FF6B6B	Merah tapi tetap dalam nuansa soft, bukan merah alarm
Informasi	#7FB3FF	Biru muda, dipakai seperlunya sebagai penyeimbang pink
Catatan penting: karena ini aplikasi kesehatan, warna status harus tetap kontras dan jelas dibedakan meski temanya lembut — jangan sampai "Waspada" dan "Bahaya" keliatan mirip saat dilihat kader di HP dengan layar kecil/di luar ruangan yang terik.
Warna Netral (teks & garis)
Nama	Hex	Penggunaan
Teks Utama	#4A3F41	Coklat keabuan lembut, bukan hitam pekat
Teks Sekunder	#8A7A7D	Deskripsi, label
Garis/Border	#F3D9DF	Pemisah antar elemen
Putih	#FFFFFF	Card, kontras konten
3. Tipografi
* Font utama (heading & UI): Quicksand atau Baloo 2 — bentuknya bulat, ramah, sesuai kesan "gemes".
* Font isi teks/body: Nunito atau Poppins — tetap terbaca jelas untuk data & tabel.
Skala Ukuran
Level	Ukuran	Berat
H1 (judul halaman)	28–32px	Bold
H2 (judul section)	22–24px	SemiBold
H3 (judul card)	18px	SemiBold
Body	14–16px	Regular
Caption/label kecil	12px	Medium
4. Ikonografi
Gaya ikon: rounded/filled cute style — sudut membulat, bentuk sederhana, ekspresif. Hindari ikon outline tipis yang terkesan teknikal/dingin.
Rekomendasi sumber ikon:
* Flaticon – kategori "cute/flat rounded" untuk ilustrasi bertema kesehatan ibu-anak, imunisasi, timbangan bayi, dsb.
* Phosphor Icons (varian "Fill" atau "Duotone") sebagai ikon fungsional UI — bisa diberi warna pink/kuning sesuai konteks.
* Lucide Icons versi "filled" untuk ikon navigasi standar (lebih netral, dipakai untuk fungsi teknis seperti edit/hapus/simpan).
Aturan penggunaan ikon:
* Ikon dekoratif/ilustrasi (mis. maskot, ikon bayi, ibu hamil, tumbuh kembang) → gaya cute, warna-warni sesuai palet.
* Ikon fungsional (edit, hapus, simpan, filter) → tetap simpel & konsisten, satu warna (pink utama atau teks utama), supaya tidak mengganggu keterbacaan fungsi.
* Setiap status data (normal/waspada/bahaya) sebaiknya punya ikon kecil pendamping (bukan cuma warna), untuk aksesibilitas — ada kader yang mungkin buta warna sebagian.
Ide maskot (opsional): karakter kecil bergaya "gemes" (misal bayi lucu, atau kapsul/ikon senyum) yang muncul di halaman kosong, notifikasi sukses, atau layar loading — memperkuat kesan ramah, apalagi aplikasi ini dipakai orang-orang yang berhadapan langsung dengan ibu & anak.

5. Komponen UI
Elemen	Aturan
Border radius	Besar & konsisten: 16–20px untuk card, 12px untuk tombol/input
Shadow	Lembut, menyebar (soft shadow), hindari shadow tajam/gelap
Tombol utama	Background pink utama, teks putih, radius besar
Tombol sekunder	Outline pink, background putih/pink pucat
Card	Background putih dengan aksen border/shadow pink muda
Spacing	Lapang, jangan padat — kesan ceria butuh "ruang bernapas"
6. Tone & Voice
* Bahasa Indonesia yang ramah dan sederhana, hindari istilah medis kaku tanpa penjelasan (target pengguna kader di lapangan, bukan hanya tenaga medis).
* Gunakan sapaan hangat di notifikasi/pesan sistem, contoh:
    * ✅ "Yeay, data berhasil disimpan!"
    * ❌ "Data berhasil dikirim ke server."
* Pesan error tetap jelas & informatif, tidak menakut-nakuti — beri instruksi solutif.

7. Catatan untuk AI Coding Tool (Antigravity)
Saat membuat komponen baru, ikuti pedoman ini secara konsisten:
1. Gunakan variabel warna dari palet di atas (idealnya didefinisikan sebagai CSS variables/design tokens, bukan hardcode hex berulang).
2. Gunakan Quicksand/Baloo 2 untuk heading, Nunito/Poppins untuk body.
3. Ikon default: rounded/filled style, bukan outline tipis.
4. Border radius besar, shadow lembut — konsisten di semua komponen.
5. Warna status wajib dibedakan dengan ikon, bukan warna saja.
6. Jangan gunakan warna merah/hijau medis yang tajam — selalu pakai versi soft dari palet di atas.
