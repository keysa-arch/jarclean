<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>JarClean</title>

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy:      #1f3c88;
            --navy-deep: #162e6e;
            --blue-mid:  #3fa9f5;
            --blue-soft: #a7d8ff;
            --blue-pale: #eaf6ff;
            --white:     #ffffff;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            min-height: 100vh;
            background: linear-gradient(145deg, #ffffff 0%, #eaf6ff 60%, #d4efff 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        /* Bubble animation */
        .bubble {
            position: fixed;
            border-radius: 50%;
            background: rgba(63,169,245,0.2);
            animation: float 6s ease-in-out infinite;
        }

        .bubble:nth-child(1){ width:80px;height:80px;top:10%;left:5%;}
        .bubble:nth-child(2){ width:40px;height:40px;top:70%;left:10%;}
        .bubble:nth-child(3){ width:60px;height:60px;top:20%;right:5%;}
        .bubble:nth-child(4){ width:30px;height:30px;bottom:15%;right:10%;}

        @keyframes float {
            0%,100% { transform: translateY(0); }
            50% { transform: translateY(-15px); }
        }

        /* Card */
        .card {
            background: rgba(255,255,255,0.9);
            backdrop-filter: blur(12px);
            border-radius: 25px;
            padding: 40px;
            width: 100%;
            max-width: 400px;
            text-align: center;
            box-shadow: 0 20px 50px rgba(0,0,0,0.1);
            z-index: 2;
        }

        /* Logo */
        .logo img {
            width: 100px;
            margin-bottom: 15px;
            animation: floatLogo 4s ease-in-out infinite;
        }

        @keyframes floatLogo {
            0%,100% { transform: translateY(0); }
            50% { transform: translateY(-6px); }
        }

        /* Brand */
        .brand {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            color: var(--navy);
        }

        .brand span {
            color: var(--blue-mid);
        }

        .tagline {
            font-size: 0.8rem;
            color: var(--blue-mid);
            letter-spacing: 2px;
            margin-bottom: 30px;
        }

        .divider {
            height: 1px;
            background: linear-gradient(to right, transparent, var(--blue-soft), transparent);
            margin: 25px 0;
        }

        /* Buttons */
        .btn {
            display: block;
            width: 100%;
            padding: 12px;
            border-radius: 50px;
            text-decoration: none;
            font-size: 0.95rem;
            margin-bottom: 10px;
            transition: 0.3s;
        }

        .btn-primary {
            background: linear-gradient(135deg, #3fa9f5, #1f3c88);
            color: white;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #1f3c88, #162e6e);
            transform: translateY(-2px);
        }

        .btn-outline {
            border: 1.5px solid var(--blue-soft);
            color: var(--navy);
        }

        .btn-outline:hover {
            background: var(--blue-pale);
        }

        .footer {
            margin-top: 20px;
            font-size: 0.75rem;
            color: #8aaac7;
        }

    </style>
</head>

<body>

    <div class="card">

        <div class="logo">
            <img src="{{ asset('vendor/adminlte/dist/img/logo.png') }}" alt="JarClean Logo">
        </div>

        <div class="brand">Jar<span>Clean</span></div>
        <div class="tagline">CLEAN • FRESH • CARE</div>

        <div class="divider"></div>

        <a href="{{ route('register') }}" class="btn btn-primary">Daftar Sekarang</a>
        <a href="{{ route('login') }}" class="btn btn-outline">Sudah punya akun? Masuk</a>

        <div class="footer">© 2025 JarClean</div>

    </div>

</body>
</html>