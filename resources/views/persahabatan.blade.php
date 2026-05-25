<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pertandingan Persahabatan</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; font-family: 'Poppins', sans-serif; margin: 0; padding: 0; }
        body { background: #A3E2FD; display: flex; justify-content: center; align-items: center; min-height: 100vh; }

        .iphone-container {
            background: #49B6EC; width: 375px; height: 812px; border-radius: 40px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2); position: relative; overflow: hidden;
            display: flex; flex-direction: column; padding: 40px 20px; align-items: center; color: #1A314B;
        }

        .header { display: flex; align-items: center; gap: 10px; margin-top: 10px; width: 100%; }
        .back-btn { background: #1A314B; color: white; border: none; padding: 6px 12px; border-radius: 15px; font-size: 12px; cursor: pointer; text-decoration: none; font-weight: bold; }
        .title { font-size: 18px; font-weight: 700; }

        .vs-container {
            display: flex; align-items: center; justify-content: center; gap: 20px; margin-top: 40px; background: #fff; padding: 20px; border-radius: 20px; width: 90%; box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        }
        .team { text-align: center; font-weight: bold; font-size: 13px; }
        .team-logo { width: 60px; height: 60px; margin-bottom: 5px; }
        .vs-text { font-size: 22px; font-weight: 800; color: #E74C3C; }

        .info-box {
            background: linear-gradient(to bottom, #E0E0E0, #9E9E9E);
            border-radius: 15px; padding: 15px; margin-top: 25px; text-align: center; width: 90%;
        }
        .info-title { font-size: 14px; font-weight: bold; margin-bottom: 5px; }
        .info-detail { background: #34495E; color: #fff; padding: 8px; border-radius: 8px; font-size: 12px; font-weight: 600; }

        .footer-banner {
            width: 100%; background: #000000; color: #FFFFFF; text-align: center;
            padding: 12px 0; position: absolute; bottom: 0; left: 0; font-size: 14px; font-weight: bold;
            display: flex; justify-content: space-around;
        }
        .footer-banner span { cursor: pointer; }
    </style>
</head>
<body>

<div class="iphone-container">
    <div class="header">
        <a href="/user/dashboard" class="back-btn">←</a>
        <h1 class="title">Friendly Match</h1>
    </div>

    <div class="vs-container">
        <div class="team">
            <img src="https://api.dicebear.com/7.x/identicon/svg?seed=Farel" class="team-logo">
            <div>Tim Farel</div>
        </div>
        <div class="vs-text">VS</div>
        <div class="team">
            <img src="https://api.dicebear.com/7.x/identicon/svg?seed=Madrid" class="team-logo">
            <div>Real Madrid</div>
        </div>
    </div>

    <div class="info-box">
        <div class="info-title">Status Pemain Kamu</div>
        <div class="info-detail">Kamu main di Babak 2 (Winger)</div>
    </div>

    <div class="info-box" style="margin-top: 15px;">
        <div class="info-title">Lokasi & Jam</div>
        <div class="info-detail" style="background: #fff; color: #1A314B;">Stadion Futsal Epic | 16:00 WIB</div>
    </div>

    <div class="footer-banner">
        <span onclick="location.href='/user/dashboard'">🏠 Home</span>
        <span onclick="location.href='/user/aktivitas'">📅 Jadwal</span>
        <span onclick="location.href='/user/dashboard'">👤 Profil</span>
    </div>
</div>

</body>
</html>
