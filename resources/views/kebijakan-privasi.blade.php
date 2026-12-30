<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kebijakan Privasi — KADER+</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #FFF0F3 0%, #FBF9FA 55%, #FFE8EE 100%);
            color: #181822;
            min-height: 100vh;
            padding: 2rem 1rem 3.5rem;
            line-height: 1.7;
        }
        .container {
            max-width: 820px;
            margin: 0 auto;
        }
        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }
        .brand {
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            text-decoration: none;
            color: #181822;
            font-weight: 700;
            font-size: 1.1rem;
        }
        .brand img {
            width: 34px;
            height: 34px;
            object-fit: contain;
        }
        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            border-radius: 9999px;
            background-color: #181822;
            color: #FFFFFF;
            text-decoration: none;
            padding: 0.5rem 1.15rem;
            font-size: 0.82rem;
            font-weight: 600;
            transition: transform 150ms ease, background-color 150ms ease;
        }
        .back-btn:hover {
            transform: translateY(-1px);
            background-color: #282838;
        }
        .card {
            background: #FFFFFF;
            border-radius: 28px;
            border: 1px solid #EFE9EC;
            box-shadow: 0 14px 36px -12px rgba(24, 24, 34, 0.08);
            padding: 2.25rem;
        }
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            border-radius: 9999px;
            background-color: #FFD6E0;
            color: #181822;
            padding: 0.3rem 0.9rem;
            font-size: 0.75rem;
            font-weight: 700;
            margin-bottom: 0.85rem;
        }
        h1 {
            font-size: 1.75rem;
            font-weight: 800;
            color: #181822;
            margin-bottom: 0.35rem;
        }
        .updated {
            font-size: 0.82rem;
            color: #5B5B6E;
            margin-bottom: 1.75rem;
        }
        .policy-list {
            display: flex;
            flex-direction: column;
            gap: 1.1rem;
        }
        .policy-item {
            background-color: #FFF9FA;
            border: 1px solid #F6E6EB;
            border-radius: 20px;
            padding: 1.15rem 1.35rem;
        }
        .policy-item h2 {
            font-size: 0.98rem;
            font-weight: 700;
            color: #181822;
            margin-bottom: 0.35rem;
        }
        .policy-item p {
            font-size: 0.88rem;
            color: #4A4A5A;
        }
        .footer {
            text-align: center;
            margin-top: 1.75rem;
            font-size: 0.78rem;
            color: #5B5B6E;
        }
        @media (max-width: 640px) {
            .card {
                padding: 1.5rem;
                border-radius: 22px;
            }
            h1 {
                font-size: 1.45rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="topbar">
            <a href="{{ url('/admin') }}" class="brand">
                <img src="{{ asset('images/logo-kader-plus.png') }}" alt="Logo KADER+">
                <span>KADER+</span>
            </a>
            <a href="{{ url('/admin/login') }}" class="back-btn">Kembali ke Login</a>
        </div>

        <main class="card">
            <span class="badge">Posyandu Siklus Hidup (ILP)</span>
            <h1>Kebijakan Privasi KADER+</h1>
            <p class="updated">Terakhir diperbarui: 29 Desember 2026</p>

            <div class="policy-list">
                <section class="policy-item">
                    <h2>1. Gambaran Umum</h2>
                    <p>KADER+ digunakan oleh kader posyandu untuk mencatat dan memantau data kegiatan Posyandu lintas siklus hidup serta mendukung proses sinkronisasi data ke sistem yang dikelola pihak berwenang.</p>
                </section>

                <section class="policy-item">
                    <h2>2. Data yang Dikumpulkan</h2>
                    <p>Identitas dasar sasaran/pasien (nama, NIK, jenis kelamin, alamat), data pemantauan kesehatan sesuai kegiatan posyandu, informasi akun kader/pengelola, serta status sinkronisasi data.</p>
                </section>

                <section class="policy-item">
                    <h2>3. Tujuan Penggunaan Data</h2>
                    <p>Pencatatan kegiatan posyandu, pemantauan sasaran, penyusunan rekapitulasi/pelaporan berjenjang, dan pengelolaan layanan sesuai kewenangan.</p>
                </section>

                <section class="policy-item">
                    <h2>4. Penyimpanan Lokal &amp; Sinkronisasi</h2>
                    <p>Data dapat disimpan sementara di perangkat lokal agar pencatatan tetap berjalan saat jaringan kurang stabil, lalu dikirim ke server saat koneksi tersedia dan status sinkronisasinya diperbarui.</p>
                </section>

                <section class="policy-item">
                    <h2>5. Kerahasiaan &amp; Keamanan</h2>
                    <p>Akses data dibatasi sesuai peran pengguna. Kader dan pengelola wajib menjaga kerahasiaan data pasien/sasaran serta dilarang menyebarluaskan atau memakai data di luar keperluan layanan resmi.</p>
                </section>

                <section class="policy-item">
                    <h2>6. Perubahan &amp; Kontak</h2>
                    <p>Kebijakan dapat diperbarui sewaktu-waktu sesuai kebutuhan sistem atau ketentuan pengelola. Pertanyaan terkait data dapat menghubungi instansi/puskesmas pengelola resmi.</p>
                </section>
            </div>
        </main>

        <p class="footer">
            &copy; 2026 KADER+ &bull; Sistem Monitoring &amp; Pendataan Posyandu
        </p>
    </div>
</body>
</html>
