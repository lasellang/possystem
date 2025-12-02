<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - NEXUS POS</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --bg-body: #0b0716;
            --primary: #8b5cf6;
            --secondary: #6d28d9;
            --glass: rgba(30, 20, 50, 0.7);
            --border: rgba(139, 92, 246, 0.3);
            --text-main: #ffffff;
            --text-muted: #dcd6f7;
            --input-bg: rgba(0,0,0,0.3);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Outfit', sans-serif; }

        body {
            background-color: var(--bg-body);
            color: var(--text-main);
            height: 100vh;
            display: flex; align-items: center; justify-content: center;
            overflow: hidden;
            position: relative;
        }

        /* Animated Background Orbs */
        .orb { position: absolute; border-radius: 50%; filter: blur(80px); z-index: -1; animation: float 10s infinite ease-in-out; }
        .orb-1 { top: 10%; left: 20%; width: 300px; height: 300px; background: var(--primary); opacity: 0.4; }
        .orb-2 { bottom: 10%; right: 20%; width: 400px; height: 400px; background: var(--secondary); opacity: 0.3; animation-delay: 5s; }

        @keyframes float {
            0%, 100% { transform: translate(0, 0); }
            50% { transform: translate(30px, 50px); }
        }

        /* Login Card */
        .login-card {
            width: 100%; max-width: 420px;
            background: var(--glass);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid var(--border);
            padding: 40px;
            border-radius: 24px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.5);
            animation: slideUp 0.6s ease-out;
            margin: 20px;
        }

        .header { text-align: center; margin-bottom: 30px; }
        .brand-icon {
            width: 60px; height: 60px;
            background: linear-gradient(135deg, var(--secondary), var(--primary));
            border-radius: 16px;
            display: flex; align-items: center; justify-content: center;
            font-size: 28px; color: white;
            margin: 0 auto 15px;
            box-shadow: 0 10px 20px rgba(139, 92, 246, 0.4);
        }
        h2 { font-size: 24px; font-weight: 700; margin-bottom: 5px; }
        p.subtitle { color: var(--text-muted); font-size: 14px; }

        /* Form Styling */
        .form-group { margin-bottom: 20px; }
        .form-label { display: block; margin-bottom: 8px; font-size: 13px; font-weight: 500; color: var(--text-muted); }
        
        .input-group { position: relative; }
        .input-group i {
            position: absolute; left: 16px; top: 50%; transform: translateY(-50%);
            color: var(--text-muted); transition: 0.3s;
        }
        
        .form-control {
            width: 100%; padding: 14px 16px 14px 45px;
            background: var(--input-bg);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 12px; color: white;
            font-size: 14px; transition: 0.3s;
        }
        .form-control:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 15px rgba(139, 92, 246, 0.2); background: rgba(0,0,0,0.5); }
        .form-control:focus + i { color: var(--primary); }

        .btn-login {
            width: 100%; padding: 14px;
            background: linear-gradient(135deg, var(--secondary), var(--primary));
            border: none; border-radius: 12px;
            color: white; font-weight: 700; font-size: 16px;
            cursor: pointer; transition: 0.3s;
            box-shadow: 0 4px 15px rgba(139, 92, 246, 0.4);
            margin-top: 10px;
        }
        .btn-login:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(139, 92, 246, 0.6); }

        /* Utilities */
        .remember-forgot {
            display: flex; justify-content: space-between; align-items: center;
            font-size: 13px; margin-bottom: 25px; color: var(--text-muted);
        }
        .remember-forgot a { color: var(--text-muted); text-decoration: none; transition: 0.3s; }
        .remember-forgot a:hover { color: var(--primary); }

        .register-link { text-align: center; margin-top: 25px; font-size: 14px; color: var(--text-muted); padding-top: 20px; border-top: 1px solid rgba(255,255,255,0.1); }
        .register-link a { color: var(--primary); font-weight: 600; text-decoration: none; }
        .register-link a:hover { text-decoration: underline; }

        .alert {
            background: rgba(239, 68, 68, 0.2);
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: #fca5a5;
            padding: 12px; border-radius: 10px;
            font-size: 13px; margin-bottom: 20px;
            display: flex; align-items: center; gap: 10px;
        }

        @keyframes slideUp { from { transform: translateY(30px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
    </style>
</head>
<body>
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>

    <div class="login-card">
        <div class="header">
            <div class="brand-icon">
                <i class="fa-solid fa-layer-group"></i>
            </div>
            <h2>Selamat Datang</h2>
            <p class="subtitle">Masuk untuk mengelola bisnis Anda</p>
        </div>

        @if ($errors->any())
            <div class="alert">
                <i class="fa-solid fa-circle-exclamation"></i>
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST">
            @csrf
            
            <div class="form-group">
                <label class="form-label">Email Address</label>
                <div class="input-group">
                    <input type="email" name="email" class="form-control" placeholder="nama@bisnis.com" value="{{ old('email') }}" required autofocus>
                    <i class="fa-regular fa-envelope"></i>
                </div>
            </div>
            
            <div class="form-group">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                    <i class="fa-solid fa-lock"></i>
                </div>
            </div>

            <div class="remember-forgot">
                <label style="display: flex; align-items: center; gap: 5px; cursor: pointer;">
                    <input type="checkbox" name="remember" style="accent-color: var(--primary);"> Ingat Saya
                </label>
                <a href="#">Lupa Password?</a>
            </div>

            <button type="submit" class="btn-login">
                Masuk ke Aplikasi <i class="fa-solid fa-arrow-right" style="margin-left: 8px;"></i>
            </button>
        </form>

        <div class="register-link">
            Baru menggunakan Nexus POS? 
            <br>
            <a href="{{ route('register') }}">Buat Akun Bisnis Gratis</a>
        </div>
    </div>
</body>
</html>