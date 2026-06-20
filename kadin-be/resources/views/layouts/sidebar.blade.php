<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel')</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif; background-color: #f7fafc; }
        .admin-wrapper { display: flex; min-height: 100vh; }
        .sidebar { width: 260px; background: #131D80; color: white; position: fixed; height: 100vh; overflow-y: auto; transition: transform 0.3s ease; z-index: 1000; }
        .sidebar-header { padding: 24px 20px; border-bottom: 1px solid rgba(255, 255, 255, 0.1); }
        .sidebar-header h2 { font-size: 20px; font-weight: 600; }
        .sidebar-header p { font-size: 12px; opacity: 0.8; margin-top: 4px; }
        .sidebar-menu { padding: 20px 0; }
        .menu-section { margin-bottom: 24px; }
        .menu-section-title { padding: 0 20px; font-size: 11px; text-transform: uppercase; letter-spacing: 1px; opacity: 0.6; margin-bottom: 8px; font-weight: 600; }
        .menu-item { display: flex; align-items: center; padding: 12px 20px; color: white; text-decoration: none; transition: all 0.3s; position: relative; }
        .menu-item:hover { background-color: rgba(255, 255, 255, 0.1); }
        .menu-item.active { background-color: rgba(255, 255, 255, 0.15); }
        .menu-item.active::before { content: ''; position: absolute; left: 0; top: 0; bottom: 0; width: 4px; background-color: white; }
        .menu-item i { width: 20px; margin-right: 12px; font-size: 16px; }
        .menu-item span { font-size: 14px; }
        .main-content { flex: 1; margin-left: 260px; transition: margin-left 0.3s ease; }
        .topbar { background: white; padding: 16px 32px; box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05); display: flex; justify-content: space-between; align-items: center; position: sticky; top: 0; z-index: 100; }
        .topbar-left { display: flex; align-items: center; gap: 16px; }
        .menu-toggle { display: none; background: none; border: none; font-size: 20px; cursor: pointer; color: #4a5568; }
        .topbar-title { font-size: 20px; font-weight: 600; color: #1a202c; }
        .topbar-right { display: flex; align-items: center; gap: 20px; }
        .user-info { display: flex; align-items: center; gap: 12px; }
        .user-avatar { width: 36px; height: 36px; border-radius: 50%; background: #131D80; display: flex; align-items: center; justify-content: center; color: white; font-weight: 600; font-size: 14px; }
        .user-details { display: flex; flex-direction: column; }
        .user-name { font-size: 14px; font-weight: 600; color: #1a202c; }
        .user-role { font-size: 12px; color: #718096; }
        .logout-btn { padding: 8px 16px; background-color: #FEC60D; color: #131D80; border: none; border-radius: 6px; cursor: pointer; font-size: 14px; font-weight: 600; transition: background-color 0.3s; }
        .logout-btn:hover { background-color: #e5b20c; }
        .content-area { padding: 32px; }
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.active { transform: translateX(0); }
            .main-content { margin-left: 0; }
            .menu-toggle { display: block; }
            .user-details { display: none; }
        }
        .overlay { display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background-color: rgba(0, 0, 0, 0.5); z-index: 999; }
        .overlay.active { display: block; }
    </style>
    @stack('styles')
</head>
<body>
    <div class="admin-wrapper">
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <h2>Admin Panel</h2>
                <p>Kadin Jateng</p>
            </div>
            <nav class="sidebar-menu">
                <div class="menu-section">
                    <div class="menu-section-title">Main</div>
                    <a href="{{ route('dashboard') }}" class="menu-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="fas fa-home"></i>
                        <span>Dashboard</span>
                    </a>
                </div>

                <div class="menu-section">
                    <div class="menu-section-title">Master</div>
                    <a href="{{ route('master.pendaftar.index') }}" class="menu-item {{ request()->routeIs('master.pendaftar*') ? 'active' : '' }}">
                        <i class="fas fa-users"></i>
                        <span>Pendaftar</span>
                    </a>
                    <a href="{{ route('master.jenis-usaha.index') }}" class="menu-item {{ request()->routeIs('master.jenis-usaha*') ? 'active' : '' }}">
                        <i class="fas fa-briefcase"></i>
                        <span>Jenis Usaha</span>
                    </a>
                    <a href="{{ route('master.kbli.index') }}" class="menu-item {{ request()->routeIs('master.kbli*') ? 'active' : '' }}">
                        <i class="fas fa-list-alt"></i>
                        <span>KBLI</span>
                    </a>
                    <a href="{{ route('master.stok-nomor.index') }}" class="menu-item {{ request()->routeIs('master.stok-nomor*') ? 'active' : '' }}">
                        <i class="fas fa-list-ol"></i>
                        <span>Stok Nomor Sertifikat</span>
                    </a>
                </div>

                <div class="menu-section">
                    <div class="menu-section-title">Settings</div>
                    <a href="{{ route('master.setting.index') }}" class="menu-item {{ request()->routeIs('master.setting*') ? 'active' : '' }}">
                        <i class="fas fa-qrcode"></i>
                        <span>Setting QRIS</span>
                    </a>
                    <a href="{{ route('profile.edit') }}" class="menu-item {{ request()->routeIs('profile*') ? 'active' : '' }}">
                        <i class="fas fa-user-circle"></i>
                        <span>Profile</span>
                    </a>
                </div>
            </nav>
        </aside>

        <div class="overlay" id="overlay"></div>

        <main class="main-content">
            <div class="topbar">
                <div class="topbar-left">
                    <button class="menu-toggle" id="menuToggle">
                        <i class="fas fa-bars"></i>
                    </button>
                    <h1 class="topbar-title">@yield('page-title', 'Dashboard')</h1>
                </div>
                <div class="topbar-right">
                    <div class="user-info">
                        <div class="user-avatar">A</div>
                        <div class="user-details">
                            <span class="user-name">Admin</span>
                            <span class="user-role">Administrator</span>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                        @csrf
                        <button type="submit" class="logout-btn">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </button>
                    </form>
                </div>
            </div>

            <div class="content-area">
                @yield('content')
            </div>
        </main>
    </div>

    <script>
        const menuToggle = document.getElementById('menuToggle');
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');

        menuToggle.addEventListener('click', () => {
            sidebar.classList.toggle('active');
            overlay.classList.toggle('active');
        });

        overlay.addEventListener('click', () => {
            sidebar.classList.remove('active');
            overlay.classList.remove('active');
        });
    </script>
    @stack('scripts')
</body>
</html>