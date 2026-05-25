<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Player - Futsal Farel</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; font-family: 'Poppins', sans-serif; margin: 0; padding: 0; }
        body { background: #A3E2FD; display: flex; justify-content: center; align-items: center; min-height: 100vh; }

        .iphone-container {
            background: #49B6EC;
            width: 375px;
            height: 812px;
            border-radius: 40px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            padding: 40px 20px;
        }

        .header { display: flex; justify-content: space-between; align-items: center; margin-top: 10px; }
        .welcome-text { color: #1A314B; font-size: 20px; font-weight: 600; }

        .logout-btn {
            background: #FF4D4D; color: white; border: none; padding: 5px 12px;
            border-radius: 15px; font-size: 12px; cursor: pointer; font-weight: bold;
            text-decoration: none;
        }

        .card {
            background: linear-gradient(to bottom, #E0E0E0, #9E9E9E);
            border-radius: 15px;
            padding: 15px;
            margin-top: 25px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            cursor: pointer;
            transition: transform 0.2s;
        }
        .card:hover { transform: scale(1.02); }

        .card-title { font-size: 14px; color: #1A314B; font-weight: bold; margin-bottom: 5px; }
        .card-value { font-size: 16px; color: #fff; font-weight: 600; background: #34495E; padding: 8px; border-radius: 8px; text-align: center; }

        .menu-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-top: 25px; }

        .menu-box {
            background: #fff; border-radius: 15px; padding: 15px; text-align: center;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05); font-size: 13px; font-weight: bold; color: #1A314B;
            cursor: pointer;
            transition: transform 0.2s;
        }
        .menu-box:hover { transform: scale(1.05); }
        .menu-box span { display: block; font-size: 11px; color: #7F8C8D; font-weight: normal; margin-top: 4px; }

        /* Banner Bawah yang Diubah Menjadi Tombol Navigasi Aktif */
        .footer-banner {
            width: 100%; background: #000000; color: #FFFFFF; text-align: center;
            padding: 12px 0; position: absolute; bottom: 0; left: 0; font-size: 14px; font-weight: bold;
            display: flex; justify-content: space-around; align-items: center;
        }
        .footer-banner span { cursor: pointer; transition: opacity 0.2s; }
        .footer-banner span:hover { opacity: 0.7; }
    </style>
</head>
<body>

<div class="iphone-container">
    <div class="header">
       <div class="welcome-text">Halo, Farel! 👋</div>
       <a href="/login" class="logout-btn">LOGOUT</a>
    </div>

    <div style="color: #1A314B; font-weight: bold; margin-top: 20px; font-size: 15px; cursor: pointer;" onclick="location.href='/user/aktivitas'">
        Aktivitas terbaru →
    </div>

    <div class="card" onclick="location.href='/user/latihan'">
        <div class="card-title">⚽ Jadwal Pelatihan</div>
        <div class="card-value">Kamis, 9 Maret 2025</div>
    </div>

    <div class="card" onclick="location.href='/user/persahabatan'">
        <div class="card-title">🤝 Pertandingan Persahabatan</div>
        <div class="card-value">Kamu main di babak 2</div>
    </div>

    <div class="card">
        <div class="card-title">🏆 JUMLAH TROFI</div>
        <div class="card-value" style="background: #27AE60;">12 Trofi Juara</div>
    </div>

    <div class="menu-grid">
        <div class="menu-box" onclick="location.href='/user/latihan'">
            Latihan Tim Farel
            <span>Sesi rutin mingguan</span>
        </div>
        <div class="menu-box" onclick="location.href='/user/ucl'">
            Turnamen UCL
            <span>Status kompetisi</span>
        </div>
    </div>

    <div class="footer-banner">
        <span onclick="location.href='/user/dashboard'">🏠 Home</span>
        <span onclick="location.href='/user/aktivitas'">📅 Jadwal</span>
        <span onclick="location.href='/user/dashboard'">👤 Profil</span>
    </div>
</div>

</body>
</html>
