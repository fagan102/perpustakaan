<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Library Login</title>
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
            /* Warna hitam keabuan yang elegan */
            background-color: #0f1113;
            background-image: 
                radial-gradient(at 0% 0%, rgba(58, 123, 213, 0.15) 0px, transparent 50%),
                radial-gradient(at 100% 100%, rgba(191, 149, 63, 0.1) 0px, transparent 50%);
        }

        .login-card {
            background: #1a1d21;
            padding: 2.5rem;
            border-radius: 24px;
            width: 100%;
            max-width: 400px;
            border: 1px solid #2d3139;
            box-shadow: 0 20px 40px rgba(0,0,0,0.4);
            text-align: center;
        }

        .logo-wrapper {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #bf953f, #fcf6ba, #b38728);
            margin: 0 auto 1.5rem;
            border-radius: 18px;
            display: flex;
            justify-content: center;
            align-items: center;
            box-shadow: 0 10px 20px rgba(191, 149, 63, 0.2);
        }

        .logo-wrapper i {
            color: #000;
            width: 35px;
            height: 35px;
        }

        h2 {
            color: #ffffff;
            margin: 0 0 0.5rem;
            font-weight: 700;
            font-size: 1.5rem;
        }

        p {
            color: #8b949e;
            font-size: 0.9rem;
            margin-bottom: 2rem;
        }

        .input-box {
            position: relative;
            margin-bottom: 1.2rem;
            text-align: left;
        }

        .input-box i {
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
            transition: all 0.3s ease;
        }

        input:focus {
            outline: none;
            border-color: #bf953f;
            background: #2b3137;
            box-shadow: 0 0 0 3px rgba(191, 149, 63, 0.1);
        }

        button {
            width: 100%;
            padding: 14px;
            margin-top: 1rem;
            border: none;
            border-radius: 12px;
            background: #bf953f;
            color: #000;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        button:hover {
            background: #e2b04a;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(191, 149, 63, 0.3);
        }

        .divider {
            margin: 1.5rem 0;
            display: flex;
            align-items: center;
            color: #484f58;
            font-size: 0.8rem;
        }

        .divider::before, .divider::after {
            content: "";
            flex: 1;
            height: 1px;
            background: #30363d;
            margin: 0 10px;
        }

        .footer-text {
            color: #8b949e;
            font-size: 0.85rem;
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

<div class="login-card">
    <div class="logo-wrapper">
        <i data-lucide="book-open"></i>
    </div>

    <h2>Digital Library</h2>
    <p>Silahkan masuk untuk meminjam buku.</p>
    
   <form method="POST" action="/login">
    @csrf

    <div class="input-box">
        <i data-lucide="mail"></i>
        <input type="email" name="email" placeholder="Email Address" required>
    </div>

    <div class="input-box">
        <i data-lucide="lock"></i>
        <input type="password" name="password" placeholder="Password" required>
    </div>

    <button type="submit">Sign In</button>
</form>

    <div class="divider">ATAU</div>

    <div class="footer-text">
        Belum punya akun? <a href="/register">Daftar Sekarang</a>
    </div>
</div>

<script>
    // Inisialisasi icon lucide
    lucide.createIcons();
</script>

</body>
</html>