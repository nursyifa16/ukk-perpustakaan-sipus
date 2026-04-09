<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPUS - Literasi Virtual</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        
        body {
            background-color: #ffffff;
            height: 100vh;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            position: relative;
        }

        body::before {
            content: '';
            position: absolute;
            width: 400px; height: 400px;
            background: radial-gradient(circle, rgba(111,168,220,0.08) 0%, rgba(255,255,255,0) 70%);
            top: -100px; right: -100px;
            z-index: 0;
        }

        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 30px 10%;
            width: 100%;
            z-index: 10;
        }

        .logo { 
        font-size: 24px; 
        font-weight: 700; 
        color: #3B4D72; 
        letter-spacing: -0.5px; 
        }

        .logo span { 
        color: #6FA8DC; 
        }

        .hero {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0 10%;
            text-align: center;
            z-index: 1;
        }

        .hero-content {
            max-width: 750px;
            animation: fadeInUp 1s ease-out;
        }

        .hero-content h1 {
            font-size: 48px; 
            font-weight: 700;
            color: #2A3B5F;
            line-height: 1.2;
            margin-bottom: 15px;
            letter-spacing: -1px;
        }

        .hero-content h1 span { 
        color: #6FA8DC; 
        }

        .hero-content p {
            font-size: 16px;
            color: #777;
            margin: 0 auto 40px auto;
            max-width: 550px;
            line-height: 1.6;
            font-weight: 400;
        }

        .auth-btns {
            display: flex;
            justify-content: center;
            gap: 15px;
        }

        .btn {
            text-decoration: none;
            padding: 14px 30px; 
            border-radius: 12px;
            font-weight: 600;
            font-size: 14px; 
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn-siswa {
            background-color: #3B4D72;
            color: white;
            box-shadow: 0 8px 20px rgba(59, 77, 114, 0.15);
        }

        .btn-siswa:hover {
            transform: translateY(-4px);
            background-color: #6FA8DC;
        }

        .btn-admin {
            background-color: #fff;
            color: #3B4D72;
            border: 1px solid #e2eafc;
        }

        .btn-admin:hover {
            transform: translateY(-4px);
            background-color: #f8faff;
            border-color: #6FA8DC;
        }

        footer {
            padding: 30px;
            text-align: center;
            color: #bbb;
            font-size: 12px;
            z-index: 10;
        }

        @media (max-width: 768px) {
            .hero-content h1 { font-size: 32px; }
            .hero-content p { font-size: 14px; }
            .auth-btns { flex-direction: column; align-items: center; }
            .btn { width: 100%; max-width: 280px; }
        }
    </style>
</head>
<body>

    <nav>
        <div class="logo">SI<span>PUS</span></div>
    </nav>

    <section class="hero">
        <div class="hero-content">
            <h1>Baca Lebih Mudah dengan <span>SIPUS</span></h1>
            <p>Platform perpustakaan digital sekolah yang memudahkan Anda menjelajah buku favorit kapan saja dan di mana saja.</p>
            
            <div class="auth-btns">
                <a href="{{ url('/login-siswa') }}" class="btn btn-siswa"> Login Siswa</a>
                <a href="{{ url('/login-admin') }}" class="btn btn-admin"> Login Admin</a>
            </div>
        </div>
    </section>

    <footer>
        &copy; 2026 SIPUS • Literasi Virtual Sekolah
    </footer>

</body>
</html>