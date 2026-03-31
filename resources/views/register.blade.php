<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Join E-Library - Register</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <style>
        * {
            box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        body {
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background-color: #0f1113;
            background-image: 
                radial-gradient(at 100% 0%, rgba(191, 149, 63, 0.15) 0px, transparent 50%),
                radial-gradient(at 0% 100%, rgba(58, 123, 213, 0.1) 0px, transparent 50%);
        }

        .reg-card {
            background: #1a1d21;
            padding: 2.5rem;
            border-radius: 24px;
            width: 100%;
            max-width: 450px;
            border: 1px solid #2d3139;
            box-shadow: 0 25px 50px rgba(0,0,0,0.5);
            text-align: center;
        }

        .header-section {
            margin-bottom: 2rem;
        }

        .logo-small {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #bf953f, #fcf6ba);
            margin: 0 auto 1rem;
            border-radius: 12px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .logo-small i {
            color: #000;
            width: 25px;
            height: 25px;
        }

        h2 {
            color: #ffffff;
            margin: 0;
            font-weight: 700;
            font-size: 1.6rem;
        }

        p {
            color: #8b949e;
            font-size: 0.85rem;
            margin-top: 5px;
        }

        .input-group {
            margin-bottom: 1.2rem;
            text-align: left;
        }

        label {
            display: block;
            color: #d1d5db;
            font-size: 0.85rem;
            margin-bottom: 8px;
            margin-left: 5px;
            font-weight: 600;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #586069;
            width: 18px;
        }

        input {
            width: 100%;
            padding: 14px 15px 14px 45px;
            background: #24292e;
            border: 1px solid #30363d;
            border-radius: 12px;
            color: #f0f6fc;
            font-size: 0.95rem;
            transition: all 0.3s;
        }

        input:focus {
            outline: none;
            border-color: #bf953f;
            background: #2b3137;
            box-shadow: 0 0 0 4px rgba(191, 149, 63, 0.1);
        }

        button {
            width: 100%;
            padding: 14px;
            margin-top: 1rem;
            border: none;
            border-radius: 12px;
            background: linear-gradient(45deg, #bf953f, #d4af37);
            color: #000;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            filter: brightness(1.1);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(191, 149, 63, 0.25);
        }

        .footer-text {
            margin-top: 2rem;
            color: #8b949e;
            font-size: 0.85rem;
            padding-top: 1.5rem;
            border-top: 1px solid #30363d;
        }

        .footer-text a {
            color: #bf953f;
            text-decoration: none;
            font-weight: 600;
        }

        .footer-text a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="reg-card">
    <div class="header-section">
        <div class="logo-small">
            <i data-lucide="user-plus"></i>
        </div>
        <h2>Daftar Anggota</h2>
        <p>Bergabung dengan komunitas pembaca kami</p>
    </div>
    
    <form method="POST" action="/register">
        @csrf

        <div class="input-group">
            <label>Nama Lengkap</label>
            <div class="input-wrapper">
                <i data-lucide="user"></i>
                <input type="text" name="nama" placeholder="Masukkan nama lengkap" required>
            </div>
        </div>

        <div class="input-group">
            <label>Alamat Email</label>
            <div class="input-wrapper">
                <i data-lucide="mail"></i>
                <input type="email" name="email" placeholder="nama@email.com" required>
            </div>
        </div>

        <div class="input-group">
            <label>Kata Sandi</label>
            <div class="input-wrapper">
                <i data-lucide="lock"></i>
                <input type="password" name="password" placeholder="Buat password kuat" required>
            </div>
        </div>

        <button type="submit">Buat Akun Sekarang</button>
    </form>

    <div class="footer-text">
        Sudah punya kartu anggota? <a href="/">Masuk di sini</a>
    </div>
</div>

<script>
    lucide.createIcons();
</script>

</body>
</html>