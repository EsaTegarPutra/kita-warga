<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Sedang Perbaikan</title>

    <style>
        /* Import font modern dari Google Fonts */
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&family=Playfair+Display:wght@700&display=swap');

        body {
            margin: 0;
            padding: 0;
            font-family: 'Inter', sans-serif;
            background-color: #ffffff;
            color: #1a1a1a;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            overflow: hidden;
        }

        .container {
            text-align: center;
            max-width: 600px;
            padding: 20px;
        }

        /* Garis aksen elegan di atas judul */
        .line {
            width: 40px;
            height: 2px;
            background-color: #1a1a1a;
            margin: 0 auto 30px;
        }

        h1 {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 24px;
            letter-spacing: -0.02em;
            color: #111;
        }

        p {
            font-size: 1.1rem;
            line-height: 1.8;
            color: #4a4a4a;
            font-weight: 300;
            margin-bottom: 40px;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 16px;
            border: 1px solid #e0e0e0;
            border-radius: 50px;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: #888;
            margin-bottom: 20px;
        }

        footer {
            margin-top: 50px;
            font-size: 0.9rem;
            color: #999;
            letter-spacing: 0.05em;
        }

        /* Animasi halus saat halaman dimuat */
        .fade-in {
            animation: fadeIn 1.2s ease-out forwards;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body>

    <div class="container fade-in">
        <div class="status-badge">System Update</div>
        <div class="line"></div>

        <h1>Sistem Sedang Perbaikan</h1>

        <p>
            Kami sedang melakukan pemeliharaan rutin untuk meningkatkan layanan kami. Mohon maaf atas ketidaknyamanan ini.
            Silakan kunjungi kembali nanti.
        </p>

        <footer>
            &copy; 2026 {{ $generalLanding?->company_name }}. Seluruh Hak Cipta Dilindungi.
        </footer>
    </div>

</body>

</html>
