<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'POS System') - NEXUS POS</title>
    
    <!-- Fonts & Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        /* =========================================
           1. THEME VARIABLES (HIGH CONTRAST DARK)
           ========================================= */
        :root {
            /* Backgrounds */
            --bg-body: #0b0716;        /* Hitam Ungu Sangat Gelap */
            --bg-sidebar: #130e24;     /* Sidebar sedikit lebih terang */
            --bg-card: #1c1630;        /* Card solid dark (agar aman) */
            --bg-input: #0f0a1e;       /* Input field sangat gelap */
            
            /* Text Colors (Kontras Tinggi) */
            --text-main: #ffffff;      /* Putih Murni */
            --text-muted: #dcd6f7;     /* Ungu Muda Pucat (Readable) */
            --text-dim: #94a3b8;       /* Abu-abu untuk placeholder */
            
            /* Accents */
            --primary: #8b5cf6;        /* Ungu Neon */
            --primary-dark: #7c3aed;
            --secondary: #6d28d9;
            --accent-glow: rgba(139, 92, 246, 0.5);
            
            /* Borders */
            --border-color: rgba(255, 255, 255, 0.1);
            --border-hover: rgba(139, 92, 246, 0.5);

            /* States */
            --success-bg: rgba(16, 185, 129, 0.15);
            --success-text: #6ee7b7;
            --danger-bg: rgba(239, 68, 68, 0.15);
            --danger-text: #fca5a5;
            --warning-bg: rgba(245, 158, 11, 0.15);
            --warning-text: #fcd34d;
        }

        /* =========================================
           2. GLOBAL RESET
           ========================================= */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Outfit', sans-serif; }
        
        body { 
            background-color: var(--bg-body); 
            color: var(--text-main); 
            font-size: 14px; 
            line-height: 1.6;
            min-height: 100vh;
        }
        
        a { text-decoration: none; color: inherit; transition: 0.3s; }
        ul { list-style: none; }
        h1, h2, h3, h4, h5, h6 { color: var(--text-main); margin-bottom: 0.5rem; font-weight: 700; }
        p { color: var(--text-muted); margin-bottom: 1rem; }

        /* =========================================
           3. LAYOUT STRUCTURE
           ========================================= */
        .wrapper { display: flex; width: 100%; min-height: 100vh; overflow-x: hidden; }
        
        /* Sidebar */
        .sidebar {
            width: 260px;
            background: var(--bg-sidebar);
            border-right: 1px solid var(--border-color);
            position: fixed; top: 0; bottom: 0; left: 0; z-index: 100;
            display: flex; flex-direction: column;
            transition: transform 0.3s ease;
        }
        .sidebar-header { 
            padding: 24px; 
            font-size: 20px; font-weight: 700; 
            color: var(--text-main);
            border-bottom: 1px solid var(--border-color);
            display: flex; align-items: center; gap: 12px;
        }
        .sidebar-header i { color: var(--primary); font-size: 24px; }
        
        .sidebar-menu { padding: 20px 12px; flex: 1; overflow-y: auto; }
        
        .nav-link {
            display: flex; align-items: center; padding: 12px 16px; 
            border-radius: 10px; color: var(--text-muted); 
            gap: 12px; font-weight: 500; margin-bottom: 4px;
            border: 1px solid transparent;
            transition: 0.2s;
        }
        .nav-link:hover { 
            background: rgba(255, 255, 255, 0.05); 
            color: var(--text-main); 
        }
        .nav-link.active { 
            background: rgba(139, 92, 246, 0.15); /* Transparan Ungu */
            color: #c4b5fd; 
            border: 1px solid rgba(139, 92, 246, 0.3);
            box-shadow: 0 0 15px rgba(139, 92, 246, 0.1);
        }
        .nav-link i { width: 20px; text-align: center; }

        /* Main Content */
        .main-content { 
            margin-left: 260px; 
            flex: 1; 
            display: flex; flex-direction: column; 
            width: calc(100% - 260px);
            min-height: 100vh;
        }
        
        /* Topbar */
        .topbar {
            height: 70px; 
            padding: 0 32px; 
            display: flex; justify-content: space-between; align-items: center;
            background: var(--bg-body); /* Match body bg agar seamless */
            border-bottom: 1px solid var(--border-color);
            position: sticky; top: 0; z-index: 90;
        }
        .user-profile { display: flex; align-items: center; gap: 12px; cursor: pointer; }
        .avatar { 
            width: 38px; height: 38px; 
            background: var(--primary); 
            color: white; border-radius: 50%; 
            display: flex; align-items: center; justify-content: center; font-weight: 700;
        }

        .content { padding: 32px; animation: fadeIn 0.5s ease-out; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

        /* =========================================
           4. COMPONENTS (CARDS, FORMS, TABLES)
           ========================================= */
        
        /* Cards */
        .card { 
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 16px; 
            padding: 24px; margin-bottom: 24px; 
            box-shadow: 0 4px 20px rgba(0,0,0,0.3);
            color: var(--text-main);
        }
        .card-header { 
            display: flex; justify-content: space-between; align-items: center; 
            margin-bottom: 20px; 
            border-bottom: 1px solid var(--border-color);
            padding-bottom: 15px;
        }
        .card-title { font-size: 18px; font-weight: 600; color: var(--text-main); margin: 0; }

        /* Forms & Inputs (CRITICAL FOR READABILITY) */
        .form-group { margin-bottom: 20px; }
        .form-label { 
            display: block; margin-bottom: 8px; 
            font-weight: 500; color: var(--text-muted); 
            font-size: 13px;
        }
        .form-control { 
            width: 100%; padding: 12px 16px; 
            background-color: var(--bg-input) !important; 
            border: 1px solid var(--border-color); 
            border-radius: 8px; 
            color: var(--text-main) !important; /* Force text white */
            font-size: 14px;
            transition: 0.3s;
        }
        .form-control::placeholder { color: var(--text-dim); }
        .form-control:focus { 
            outline: none; 
            border-color: var(--primary); 
            box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.2); 
            background-color: #16102a !important;
        }
        /* Fix Select Option Background */
        select.form-control option {
            background-color: var(--bg-card);
            color: var(--text-main);
        }

        /* Tables */
        .table-responsive { overflow-x: auto; border: 1px solid var(--border-color); border-radius: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th { 
            text-align: left; padding: 14px 16px; 
            background: #251d3d; /* Darker than card */
            color: var(--text-main); 
            font-weight: 600; font-size: 13px; 
            border-bottom: 1px solid var(--border-color);
        }
        td { 
            padding: 14px 16px; 
            border-bottom: 1px solid var(--border-color); 
            color: var(--text-muted); 
            vertical-align: middle;
        }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background: rgba(255,255,255,0.03); color: var(--text-main); }

        /* =========================================
           5. BUTTONS (REFINED & NEON GLOW)
           ========================================= */
        .btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 8px;
            padding: 10px 20px; border-radius: 10px; font-weight: 600; font-size: 14px;
            cursor: pointer; border: 1px solid transparent; transition: 0.3s;
            text-transform: capitalize;
        }
        .btn:active { transform: scale(0.96); }

        /* Primary: Ungu Neon */
        .btn-primary { 
            background: linear-gradient(135deg, var(--secondary), var(--primary)); 
            color: white; 
            box-shadow: 0 4px 15px rgba(139, 92, 246, 0.4);
            border: none;
        }
        .btn-primary:hover { 
            box-shadow: 0 6px 20px rgba(139, 92, 246, 0.6); 
            filter: brightness(1.1);
        }

        /* Secondary/Outline: Transparan */
        .btn-outline { 
            background: transparent; 
            border: 1px solid var(--border-color); 
            color: var(--text-muted); 
        }
        .btn-outline:hover { 
            border-color: var(--primary); 
            color: white; 
            background: rgba(139, 92, 246, 0.1);
            box-shadow: 0 0 10px rgba(139, 92, 246, 0.2);
        }

        /* Success: Hijau */
        .btn-success { 
            background: rgba(16, 185, 129, 0.2); 
            color: #34d399; 
            border: 1px solid rgba(16, 185, 129, 0.3); 
        }
        .btn-success:hover { 
            background: rgba(16, 185, 129, 0.3); 
            color: #6ee7b7;
            box-shadow: 0 0 10px rgba(16, 185, 129, 0.2);
        }

        /* Danger: Merah */
        .btn-danger { 
            background: rgba(239, 68, 68, 0.2); 
            color: #fca5a5; 
            border: 1px solid rgba(239, 68, 68, 0.3); 
        }
        .btn-danger:hover { 
            background: rgba(239, 68, 68, 0.3); 
            color: #fecaca;
            box-shadow: 0 0 10px rgba(239, 68, 68, 0.2);
        }
        
        .btn-sm { padding: 6px 12px; font-size: 12px; border-radius: 8px; }

        /* =========================================
           6. UTILITIES & OVERRIDES
           ========================================= */
        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; }
        .page-title { font-size: 24px; color: white; margin-bottom: 4px; }
        
        /* Badges */
        .badge { padding: 4px 10px; border-radius: 50px; font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; }
        .badge-success { background: var(--success-bg); color: var(--success-text); border: 1px solid rgba(16, 185, 129, 0.2); }
        .badge-danger { background: var(--danger-bg); color: var(--danger-text); border: 1px solid rgba(239, 68, 68, 0.2); }
        .badge-warning { background: var(--warning-bg); color: var(--warning-text); border: 1px solid rgba(245, 158, 11, 0.2); }
        .badge-primary { background: rgba(139, 92, 246, 0.2); color: #c4b5fd; border: 1px solid rgba(139, 92, 246, 0.3); }

        /* Fix Product Grid in POS Page */
        .product-card {
            background-color: var(--bg-card) !important;
            border: 1px solid var(--border-color) !important;
            color: var(--text-main) !important;
        }
        .product-card:hover {
            border-color: var(--primary) !important;
            transform: translateY(-5px);
        }
        .product-card .price { color: var(--primary); font-weight: bold; }

        /* Modal Overrides */
        .modal-content { background-color: #1e1633 !important; border: 1px solid var(--border-color) !important; color: white !important; }
        .close-btn { color: white !important; }

        /* Mobile */
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.active { transform: translateX(0); }
            .main-content { margin-left: 0; width: 100%; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="wrapper">
        <!-- Sidebar -->
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <i class="fa-solid fa-layer-group"></i>
                <span>NEXUS POS</span>
            </div>
            <ul class="sidebar-menu">
                <li class="nav-item">
                    <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="fa-solid fa-chart-pie"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('pos.index') }}" class="nav-link {{ request()->routeIs('pos.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-cart-shopping"></i> Kasir (POS)
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('products.index') }}" class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-box"></i> Produk
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('categories.index') }}" class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-tags"></i> Kategori
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('transactions.index') }}" class="nav-link {{ request()->routeIs('transactions.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-receipt"></i> Riwayat
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('finance.index') }}" class="nav-link {{ request()->routeIs('finance.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-wallet"></i> Keuangan
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('debts.index') }}" class="nav-link {{ request()->routeIs('debts.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-file-invoice-dollar"></i> Hutang
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('reports.index') }}" class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-chart-line"></i> Laporan
                    </a>
                </li>
                
                <li class="nav-item" style="margin-top: 20px; border-top: 1px solid var(--border-color); padding-top:10px;">
                    <a href="{{ route('analysis.index') }}" class="nav-link {{ request()->routeIs('analysis.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-wand-magic-sparkles"></i> AI Analysis
                    </a>
                </li>
            </ul>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <header class="topbar">
                <button class="btn-outline btn-sm" id="sidebarToggle" style="display: none; border-color:white; color:white;">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <div style="flex:1;"></div>
                <div class="user-profile">
                    <div style="text-align: right; margin-right: 12px;">
                        <div style="font-weight: 600; color: white;">{{ Auth::user()->name ?? 'Guest' }}</div>
                        <div style="font-size: 12px; color: var(--text-muted);">{{ ucfirst(Auth::user()->role ?? '') }}</div>
                    </div>
                    <div class="avatar">
                        {{ substr(Auth::user()->name ?? 'G', 0, 1) }}
                    </div>
                    <form action="{{ route('logout') }}" method="POST" style="margin-left: 15px;">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-danger" style="border-radius: 50%; width: 32px; height: 32px; padding: 0; display:flex; justify-content:center;"><i class="fa-solid fa-power-off"></i></button>
                    </form>
                </div>
            </header>

            <div class="content">
                @if(session('success'))
                    <div class="card" style="background: var(--success-bg); border-left: 4px solid var(--success-text); padding: 15px; color: var(--success-text); margin-bottom: 20px;">
                        <i class="fa-solid fa-check-circle"></i> {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="card" style="background: var(--danger-bg); border-left: 4px solid var(--danger-text); padding: 15px; color: var(--danger-text); margin-bottom: 20px;">
                        <i class="fa-solid fa-circle-exclamation"></i> {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>

    <script>
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebar = document.getElementById('sidebar');
        if (window.innerWidth <= 768) { sidebarToggle.style.display = 'block'; }
        sidebarToggle.addEventListener('click', () => { sidebar.classList.toggle('active'); });
    </script>
    @stack('scripts')
</body>
</html>