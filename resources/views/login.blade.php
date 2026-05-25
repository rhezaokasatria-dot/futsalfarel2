<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login & Register - Futsal Farel</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; font-family: 'Poppins', sans-serif; margin: 0; padding: 0; }
        body { background: #A3E2FD; display: flex; justify-content: center; align-items: center; min-height: 100vh; }

        .iphone-container {
            background: #49B6EC; width: 375px; height: 812px; border-radius: 40px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2); position: relative;
            overflow: hidden; display: flex; flex-direction: column; padding: 40px 25px; align-items: center;
        }

        .back-btn { align-self: flex-start; color: white; text-decoration: none; font-size: 20px; margin-top: 10px; font-weight: bold; }

        .welcome-title { font-size: 32px; color: #1A314B; font-weight: 700; margin-top: 15px; text-transform: lowercase; }

        /* Avatar Lingkaran Profil */
        .avatar-circle {
            width: 90px; height: 90px; background: #fff; border-radius: 50%;
            margin-top: 20px; overflow: hidden; border: 3px solid #fff;
            display: flex; justify-content: center; align-items: center;
        }
        .avatar-circle img { width: 100%; height: 100%; object-fit: cover; }

        /* Tab Tombol Pilihan Form */
        .tab-container { display: flex; gap: 10px; margin-top: 20px; width: 100%; }
        .tab-btn { flex: 1; padding: 8px; border: none; border-radius: 10px; font-weight: bold; cursor: pointer; background: #34495E; color: #fff; font-size: 12px; }
        .tab-btn.active { background: #1A314B; border: 2px solid #fff; }

        /* Form Styling Abu-Abu Halus Sesuai Figma */
        .form-container { width: 100%; margin-top: 20px; display: none; }
        .form-container.active { display: block; }

        .input-group { display: flex; flex-direction: column; gap: 5px; margin-bottom: 15px; width: 100%; }
        .input-group label { font-size: 14px; color: #1A314B; font-weight: 600; text-transform: lowercase; }
        .input-group input {
            background: linear-gradient(to right, #E0E0E0, #BDBDBD);
            border: none; padding: 14px 15px; border-radius: 15px;
            font-size: 14px; color: #1A314B; width: 100%; outline: none;
        }
        .input-group input::placeholder { color: #7F8C8D; }

        .error-box { background: #FFCDCD; color: #D32F2F; padding: 10px; border-radius: 10px; font-size: 12px; font-weight: bold; margin-bottom: 15px; width: 100%; text-align: center; }

        .submit-btn {
            width: 100%; background: #9B5DE5; color: white; border: none; padding: 14px;
            border-radius: 25px; font-size: 16px; font-weight: bold; cursor: pointer;
            text-transform: uppercase; margin-top: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        .footer-banner {
            width: 100%; background: #000000; color: #FFFFFF; text-align: center;
            padding: 12px 0; position: absolute; bottom: 0; left: 0; font-size: 16px; font-weight: bold;
            text-transform: uppercase;
        }
    </style>
</head>
<body>

<div class="iphone-container">
    <a href="/" class="back-btn">←</a>

    <div class="welcome-title">welcome</div>

    <div class="avatar-circle">
        <img src="https://api.dicebear.com/7.x/bottts/svg?seed=Farel" alt="Avatar">
    </div>

    <div class="tab-container">
        <button class="tab-btn active" id="login-tab-btn" onclick="switchTab('login')">LOGIN</button>
        <button class="tab-btn" id="register-tab-btn" onclick="switchTab('register')">DAFTAR AKUN</button>
    </div>

    @if($errors->any())
        <div class="error-box">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="/login" method="POST" class="form-container active" id="login-form">
        @csrf
        <div class="input-group">
            <label>email</label>
            <input type="email" name="email" placeholder="masukkan email..." required>
        </div>
        <div class="input-group">
            <label>password</label>
            <input type="password" name="password" placeholder="masukkan password..." required>
        </div>
        <button type="submit" class="submit-btn">MASUK</button>
    </form>

    <form action="/login" method="POST" class="form-container" id="register-form" onsubmit="alert('Akun berhasil didaftarkan! Silakan coba login.');">
        @csrf
        <div class="input-group">
            <label>nama lengkap</label>
            <input type="text" placeholder="nama kamu..." required>
        </div>
        <div class="input-group">
            <label>email baru</label>
            <input type="email" placeholder="buat email..." required>
        </div>
        <div class="input-group">
            <label>buat password</label>
            <input type="password" placeholder="buat password..." required>
        </div>
        <button type="button" class="submit-btn" style="background: #2ECC71;" onclick="switchTab('login')">DAFTAR SEKARANG</button>
    </form>

    <div class="footer-banner" id="form-footer">
        HELLO
    </div>
</div>

<script>
    // JS pemindah tab agar interaktif dan gampang dipakai user
    function switchTab(type) {
        const loginForm = document.getElementById('login-form');
        const registerForm = document.getElementById('register-form');
        const loginBtn = document.getElementById('login-tab-btn');
        const registerBtn = document.getElementById('register-tab-btn');
        const footer = document.getElementById('form-footer');

        if(type === 'login') {
            loginForm.classList.add('active');
            registerForm.classList.remove('active');
            loginBtn.classList.add('active');
            registerBtn.classList.remove('active');
            footer.innerText = "HELLO";
        } else {
            registerForm.classList.add('active');
            loginForm.classList.remove('active');
            registerBtn.classList.add('active');
            loginBtn.classList.remove('active');
            footer.innerText = "REGISTRATION";
        }
    }

    // Cek otomatis kalau ada parameter ?tab=register dari halaman depan
    const urlParams = new URLSearchParams(window.location.search);
    if(urlParams.get('tab') === 'register') {
        switchTab('register');
    }
</script>

</body>
</html>
