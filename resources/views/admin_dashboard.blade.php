<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Futsal Farel</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; font-family: 'Poppins', sans-serif; margin: 0; padding: 0; }
        body { background: #A3E2FD; display: flex; justify-content: center; align-items: center; min-height: 100vh; }

        .iphone-container {
            background: #1A252F; /* Warna gelap khusus tema admin agar beda */
            width: 375px;
            height: 812px;
            border-radius: 40px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            padding: 40px 20px;
        }

        .header { display: flex; justify-content: space-between; align-items: center; margin-top: 10px; }
        .welcome-text { color: #fff; font-size: 18px; font-weight: 600; }
        .role-badge { background: #E74C3C; color: white; padding: 2px 8px; border-radius: 10px; font-size: 10px; margin-top: 2px; display: inline-block;}

        .logout-btn {
            background: #34495E; color: white; border: none; padding: 6px 14px;
            border-radius: 15px; font-size: 12px; cursor: pointer; font-weight: bold;
            text-decoration: none;
        }

        .admin-section-title { color: #ECF0F1; font-size: 14px; font-weight: bold; margin-top: 30px; text-transform: uppercase; letter-spacing: 1px;}

        .menu-vertical { display: flex; flex-direction: column; gap: 15px; margin-top: 15px; }
        .menu-item {
            background: #2C3E50; border: 1px solid #34495E; border-radius: 12px; padding: 15px;
            color: #fff; font-size: 15px; font-weight: 600; display: flex; justify-content: space-between; align-items: center;
        }
        .action-indicator { background: #E67E22; font-size: 11px; padding: 3px 8px; border-radius: 20px; }

        .footer-banner {
            width: 100%; background: #000000; color: #FFFFFF; text-align: center;
            padding: 12px 0; position: absolute; bottom: 0; left: 0; font-size: 16px; font-weight: bold;
        }
    </style>
</head>
<body>

<div class="iphone-container">
    <div class="header">
        <div>
            <div class="welcome-text">Halo, Manager Juna! 👋</div>
            <span class="role-badge">TIM JUNA (TJ) OVERSIGHT</span>
        </div>
        <a href="/login" class="logout-btn">LOGOUT</a>
    </div>

    <div class="admin-section-title">Panel Kontrol Admin</div>

    <div class="menu-vertical">
        <div class="menu-item">
            📅 Kelola Jadwal Latihan
            <span class="action-indicator">Atur Jam</span>
        </div>
        <div class="menu-item">
            👥 Manajemen Anggota Tim
            <span class="action-indicator" style="background:#2980B9;">15 Pemain</span>
        </div>
        <div class="menu-item">
            💰 Konfirmasi Kas & Bayar Lapangan
            <span class="action-indicator" style="background:#27AE60;">Cek Saldo</span>
        </div>
        <div class="menu-item">
            👕 Pesanan Jersi Baru
            <span class="action-indicator" style="background:#8E44AD;">Proses</span>
        </div>
    </div>

    <div class="footer-banner">
        FAREL FUTSAL MANAGEMENT
    </div>
</div>

</body>
</html>
