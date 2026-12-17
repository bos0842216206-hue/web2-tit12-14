<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            background-color: #0f172a;
            background-image:
                radial-gradient(at 0% 0%, rgba(56, 189, 248, 0.15) 0px, transparent 50%),
                radial-gradient(at 100% 100%, rgba(168, 85, 247, 0.15) 0px, transparent 50%);
            background-attachment: fixed;
            color: #f8fafc;
            font-family: 'Prompt', sans-serif;
            min-height: 100vh;
            margin: 0;
            padding-bottom: 50px;
        }

        /* แถบเมนูด้านบน (Navbar) */
        .cool-navbar {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: rgba(15, 23, 42, 0.75);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 10px 30px -10px rgba(0, 0, 0, 0.5);
            padding: 14px 24px;
            margin-bottom: 35px;
        }

        .nav-container {
            max-width: 1100px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
        }

        .nav-brand {
            font-size: 20px;
            font-weight: 700;
            background: linear-gradient(90deg, #38bdf8, #a855f7);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-decoration: none;
            letter-spacing: 0.5px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .nav-link {
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            padding: 9px 18px;
            border-radius: 10px;
            transition: all 0.25s ease;
            color: #cbd5e1;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        .nav-link:hover {
            color: #f8fafc;
            background: rgba(56, 189, 248, 0.15);
            border-color: rgba(56, 189, 248, 0.5);
            box-shadow: 0 0 15px rgba(56, 189, 248, 0.25);
            transform: translateY(-2px);
        }

        /* ปุ่มเพิ่มสินค้าแบบเด่น */
        .nav-link-primary {
            background: linear-gradient(90deg, #38bdf8, #818cf8);
            color: #0f172a;
            font-weight: 600;
            border: none;
            box-shadow: 0 4px 14px rgba(56, 189, 248, 0.3);
        }

        .nav-link-primary:hover {
            color: #0f172a;
            background: linear-gradient(90deg, #7dd3fc, #a5b4fc);
            box-shadow: 0 6px 20px rgba(56, 189, 248, 0.5);
            transform: translateY(-2px);
        }

        /* พื้นที่เนื้อหาหลัก */
        .main-content {
            padding: 0 15px;
        }
    </style>
</head>
<body>
    <nav class="cool-navbar">
        <div class="nav-container">
            <a href="{{ route('products.index') }}" class="nav-brand">
                ⚡ PRODUCT HUB
            </a>

            <div class="nav-links">
                <a href="{{ route('products.index') }}" class="nav-link">
                    📋 รายการสินค้า
                </a>
                <a href="{{ route('products.create') }}" class="nav-link nav-link-primary">
                    ➕ เพิ่มสินค้า
                </a>
            </div>
        </div>
    </nav>

    <main class="main-content">
        @yield('content')
    </main>
</body>
</html>
