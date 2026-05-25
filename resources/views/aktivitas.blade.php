<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aktivitas Terbaru</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; font-family: 'Poppins', sans-serif; margin: 0; padding: 0; }
        body { background: #A3E2FD; display: flex; justify-content: center; align-items: center; min-height: 100vh; }

        .iphone-container {
            background: #49B6EC; width: 375px; height: 812px; border-radius: 40px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2); position: relative; overflow: hidden;
            display: flex; flex-direction: column; padding: 40px 20px;
        }

        .header { display: flex; align-items: center; gap: 10px; margin-top: 10px; }
        .back-btn { background: #1A314B; color: white; border: none; padding: 6px 12px; border-radius: 15px; font-size: 12px; cursor: pointer; text-decoration: none; font-weight: bold; }
        .title { font-size: 20px; color: #1A314B; font-weight: 700; }

        .list-container { display: flex; flex-direction: column; gap: 15px; margin-top: 30px; }

        .activity-card {
            background: linear-gradient(to bottom, #E0E0E0, #9E9E9E);
            border-radius: 20px; padding: 15px; display: flex; align-items: center; gap: 15px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1); cursor: pointer; text-decoration: none; color: inherit;
        }

        .icon-ball {
            width: 40px; height: 40px; background: #fff; border-radius: 50%;
            display: flex; justify-content: center; align-items: center; font-size: 18px;
        }

        .card-text { flex: 1; }
        .card-text h3 { font-size: 14px; color: #1A314B; font-weight: bold; }
        .card-text p { font-size: 11px; color: #fff; margin-top: 2px; }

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
        <h1 class="title">Aktivitas terbaru</h1>
    </div>

    <div class="list-container">
        <div class="activity-card" onclick="location.href='/user/latihan'">
            <div class="icon-ball">⚽</div>
            <div class="card-text">
                <h3>Latihan Tim Farel</h3>
                <p>Minggu, 26 Juni 2026</p>
            </div>
        </div>

        <div class="activity-card" onclick="location.href='/user/persahabatan'">
            <div class="icon-ball">🤝</div>
            <div class="card-text">
                <h3>Pertandingan Persahabatan</h3>
                <p>Tim Farel vs Real Madrid</p>
            </div>
        </div>

        <div class="activity-card" onclick="location.href='/user/ucl'">
            <div class="icon-ball">🏆</div>
            <div class="card-text">
                <h3>Turnamen UCL</h3>
                <p>Selasa, 28 April 2026</p>
            </div>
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
