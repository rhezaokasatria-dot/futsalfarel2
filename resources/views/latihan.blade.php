<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Latihan Tim Farel</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; font-family: 'Poppins', sans-serif; margin: 0; padding: 0; }
        body { background: #A3E2FD; display: flex; justify-content: center; align-items: center; min-height: 100vh; }

        .iphone-container {
            background: #49B6EC; width: 375px; height: 812px; border-radius: 40px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2); position: relative; overflow: hidden;
            display: flex; flex-direction: column; padding: 40px 20px; color: #1A314B;
        }

        .header { display: flex; align-items: center; gap: 10px; margin-top: 10px; }
        .back-btn { background: #1A314B; color: white; border: none; padding: 6px 12px; border-radius: 15px; font-size: 12px; cursor: pointer; text-decoration: none; font-weight: bold; }
        .title { font-size: 20px; font-weight: 700; }

        .section-tag { background: #fff; padding: 4px 12px; border-radius: 15px; font-size: 11px; font-weight: bold; display: inline-block; margin-top: 15px; align-self: flex-start; }

        .info-box {
            background: #A3E2FD; border: 2px solid #fff; border-radius: 15px; padding: 10px;
            text-align: center; font-size: 12px; font-weight: bold; margin-top: 10px;
        }

        .player-section { margin-top: 15px; }
        .player-grid { display: flex; gap: 10px; margin-top: 8px; justify-content: center; }

        .player-card { text-align: center; font-size: 11px; font-weight: bold; }
        .player-img { width: 65px; height: 65px; border-radius: 50%; border: 2px solid #fff; object-fit: cover; background: #fff; }

        .modul-box {
            background: linear-gradient(to bottom, #E0E0E0, #9E9E9E);
            border-radius: 15px; padding: 15px; margin-top: 15px; text-align: center; color: #1A314B;
        }
        .modul-title { font-size: 13px; font-weight: bold; margin-bottom: 5px; }
        .modul-detail { background: #34495E; color: #fff; padding: 6px; border-radius: 8px; font-size: 11px; }

        .footer-banner {
            width: 100%; background: #000000; color: #FFFFFF; text-align: center;
            padding: 12px 0; position: absolute; bottom: 0; left: 0; font-size: 14px; font-weight: bold;
            display: flex; justify-content: space-around; align-items: center;
        }
        .footer-banner span { cursor: pointer; }
    </style>
</head>
<body>

<div class="iphone-container">
    <div class="header">
        <a href="/user/dashboard" class="back-btn">←</a>
        <h1 class="title">Latihan Tim Farel</h1>
    </div>

    <span class="section-tag">- Jadwal Terdekat -</span>
    <div class="info-box">
        Selasa, 10 Maret 2026 <br> Lapangan Futsal Utama
    </div>

    <div class="player-section">
        <span class="section-tag">Daftar Pemain:</span>
        <div class="player-grid">
            <div class="player-card">
                <img src="https://api.dicebear.com/7.x/adventurer/svg?seed=Farel" class="player-img">
                <div>Farel (C)</div>
            </div>
            <div class="player-card">
                <img src="https://api.dicebear.com/7.x/adventurer/svg?seed=Juna" class="player-img">
                <div>Juna</div>
            </div>
            <div class="player-card">
                <img src="https://api.dicebear.com/7.x/adventurer/svg?seed=Ronaldo" class="player-img">
                <div>Ronaldo</div>
            </div>
        </div>
    </div>

    <div class="modul-box">
        <div class="modul-title">Modul Hari Ini</div>
        <div class="modul-detail">Jogging & Light Passing & Taktik Serangan Balik</div>
    </div>

    <div class="footer-banner">
        <span onclick="location.href='/user/dashboard'">🏠 Home</span>
        <span onclick="location.href='/user/aktivitas'">📅 Jadwal</span>
        <span onclick="location.href='/user/dashboard'">👤 Profil</span>
    </div>
</div>

</body>
</html>
