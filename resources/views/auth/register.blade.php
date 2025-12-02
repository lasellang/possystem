<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Bisnis - NEXUS POS</title>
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
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Outfit', sans-serif; }

        body {
            background-color: var(--bg-body);
            color: var(--text-main);
            min-height: 100vh;
            display: flex; align-items: center; justify-content: center;
            overflow-x: hidden;
            /* Animated Background */
            background-image: 
                radial-gradient(circle at 10% 10%, rgba(139, 92, 246, 0.15) 0%, transparent 40%),
                radial-gradient(circle at 90% 90%, rgba(109, 40, 217, 0.15) 0%, transparent 40%);
        }

        /* Ambient Orbs */
        .orb { position: absolute; border-radius: 50%; filter: blur(80px); z-index: -1; }
        .orb-1 { top: -50px; left: -50px; width: 300px; height: 300px; background: var(--primary); opacity: 0.4; }
        .orb-2 { bottom: -50px; right: -50px; width: 400px; height: 400px; background: var(--secondary); opacity: 0.3; }

        .container {
            width: 100%; max-width: 900px;
            padding: 20px;
            display: flex; gap: 40px; align-items: center; justify-content: center;
            z-index: 10;
        }

        /* Left Side (Illustration/Text) - Hidden on Mobile */
        .info-side { flex: 1; display: none; }
        @media(min-width: 768px) { .info-side { display: block; } }

        .brand { font-size: 32px; font-weight: 800; background: linear-gradient(to right, #fff, #c4b5fd); -webkit-background-clip: text; -webkit-text-fill-color: transparent; margin-bottom: 20px; }
        .features li { margin-bottom: 15px; display: flex; align-items: center; gap: 12px; color: var(--text-muted); font-size: 15px; }
        .features i { color: var(--primary); width: 24px; text-align: center; }

        /* Right Side (Form) */
        .form-card {
            flex: 1.2;
            background: var(--glass);
            backdrop-filter: blur(20px);
            border: 1px solid var(--border);
            padding: 40px;
            border-radius: 24px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.5);
            animation: slideUp 0.6s ease-out;
        }

        h2 { font-size: 24px; margin-bottom: 10px; color: white; }
        p.subtitle { color: var(--text-muted); font-size: 14px; margin-bottom: 30px; }

        .form-grid {
            display: grid; grid-template-columns: 1fr 1fr; gap: 20px;
        }
        .full-width { grid-column: span 2; }

        .form-group { margin-bottom: 20px; position: relative; }
        .form-label { display: block; margin-bottom: 8px; font-size: 13px; font-weight: 500; color: var(--text-muted); }
        .form-control {
            width: 100%; padding: 12px 16px;
            background: rgba(0,0,0,0.3);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 10px; color: white;
            transition: 0.3s;
        }
        .form-control:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 15px rgba(139, 92, 246, 0.2); }

        .btn-submit {
            width: 100%; padding: 14px;
            background: linear-gradient(135deg, var(--secondary), var(--primary));
            border: none; border-radius: 12px;
            color: white; font-weight: 700; font-size: 16px;
            cursor: pointer; transition: 0.3s;
            box-shadow: 0 4px 15px rgba(139, 92, 246, 0.4);
        }
        .btn-submit:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(139, 92, 246, 0.6); }

        .login-link { text-align: center; margin-top: 20px; font-size: 14px; color: var(--text-muted); }
        .login-link a { color: var(--primary); font-weight: 600; text-decoration: none; }
        .login-link a:hover { text-decoration: underline; }

        @keyframes slideUp { from { transform: translateY(30px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }

        /* Mobile Responsive */
        @media(max-width: 600px) {
            .form-grid { grid-template-columns: 1fr; gap: 0; }
            .full-width { grid-column: span 1; }
        }
    </style>
</head>
<body>
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>

    <div class="container">
        <!-- Info Side -->
        <div class="info-side">
            <div class="brand"><i class="fa-solid fa-layer-group"></i> NEXUS POS</div>
            <h3 style="margin-bottom: 20px; line-height: 1.5;">Kelola Bisnis Anda<br>Dengan Teknologi AI.</h3>
            <ul class="features">
                <li><i class="fa-solid fa-check-circle"></i> Manajemen Stok Real-time</li>
                <li><i class="fa-solid fa-check-circle"></i> Kasir Cepat & Struk Otomatis</li>
                <li><i class="fa-solid fa-check-circle"></i> Laporan Keuangan Lengkap</li>
                <li><i class="fa-solid fa-check-circle"></i> AI Business Consultant</li>
            </ul>
        </div>

        <!-- Form Side -->
        <div class="form-card">
            <h2>Buat Akun Baru</h2>
            <p class="subtitle">Lengkapi data diri dan usaha Anda untuk memulai.</p>

            <form action="{{ route('register') }}" method="POST">
                @csrf
                
                <div class="form-grid">
                    <!-- Data Diri -->
                    <div class="full-width" style="border-bottom: 1px solid rgba(255,255,255,0.1); padding-bottom: 10px; margin-bottom: 15px; font-weight: bold; color: var(--primary);">
                        1. Informasi Pemilik
                    </div>

                    <div class="form-group">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control" placeholder="Jhon Doe" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email Aktif</label>
                        <input type="email" name="email" class="form-control" placeholder="email@bisnis.com" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" class="form-control" placeholder="••••••••" required>
                    </div>

                    <!-- Data Usaha -->
                    <div class="full-width" style="border-bottom: 1px solid rgba(255,255,255,0.1); padding-bottom: 10px; margin-bottom: 15px; margin-top: 10px; font-weight: bold; color: var(--primary);">
                        2. Detail Usaha
                    </div>

                    <div class="form-group">
                        <label class="form-label">Nama Usaha / Toko</label>
                        <input type="text" name="business_name" class="form-control" placeholder="Contoh: Kopi Kenangan" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">No. Telepon / WA</label>
                        <input type="text" name="phone" class="form-control" placeholder="0812..." required>
                    </div>
                    <div class="form-group full-width">
                        <label class="form-label">Alamat Lengkap</label>
                        <textarea name="address" class="form-control" rows="2" placeholder="Jl. Sudirman No. 10..." required></textarea>
                    </div>
                </div>

                <button type="submit" class="btn-submit">Daftar Sekarang <i class="fa-solid fa-arrow-right"></i></button>
            </form>

            <div class="login-link">
                Sudah punya akun? <a href="{{ route('login') }}">Masuk Disini</a>
            </div>
        </div>
    </div>
</body>
</html>