<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Turnamen UCL</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; font-family: 'Poppins', sans-serif; margin: 0; padding: 0; }
        body { background: #A3E2FD; display: flex; justify-content: center; align-items: center; min-height: 100vh; }

        .iphone-container {
            background: #49B6EC; width: 375px; height: 812px; border-radius: 40px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2); position: relative; overflow: hidden;
            display: flex; flex-direction: column; padding: 40px 20px; align-items: center;
        }

        .header { display: flex; align-items: center; gap: 10px; margin-top: 10px; width: 100%; text-align: left; }
        .back-btn { background: #1A314B; color: white; border: none; padding: 6px 12px; border-radius: 15px; font-size: 12px; cursor: pointer; text-decoration: none; font-weight: bold; }
        .title { font-size: 20px; color: #1A314B; font-weight: 700; }

        .ucl-logo { width: 150px; height: 150px; margin-top: 30px; object-fit: contain; }

        .status-box {
            background: #fff; padding: 12px 30px; border-radius: 20px;
            color: #1A314B; font-weight: bold; font-size: 14px; margin-top: 20px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05); text-align: center; width: 90%;
        }

        .desc-box {
            background: #2C3E50; border: 1px solid #34495E; border-radius: 20px;
            padding: 15px; color: #fff; font-size: 11px; text-align: center;
            line-height: 1.6; margin-top: 20px; width: 90%; font-weight: 500;
        }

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
        <h1 class="title">Turnamen UCL</h1>
    </div>

    <img src="https://cdn-icons-png.flaticon.com/512/5370/5370166.png" class="ucl-logo" alt="UCL Trophy">

    <div class="status-box">
        The Champions True <br> Futsal Team Tournament & Bracket
    </div>

    <div class="desc-box">
        Turnamen bergengsi antar tim futsal regional. Pastikan stamina dan strategi tim Farel dalam kondisi prima untuk menembus babak knock-out!
    </div>

    <div class="footer-banner">
        <span onclick="location.href='/user/dashboard'">🏠 Home</span>
        <span onclick="location.href='/user/aktivitas'">📅 Jadwal</span>
        <span onclick="location.href='/user/dashboard'">👤 Profil</span>
    </div>
</div>

</body>
</html>
