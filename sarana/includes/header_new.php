<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aspirasi Pengaduan Sarana Sekolah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --bg-dark: #0a0a0a;
            --bg-card: rgba(255, 255, 255, 0.05);
            --bg-glass: rgba(255, 255, 255, 0.1);
            --neon-cyan: #00d4ff;
            --neon-purple: #8b5cf6;
            --neon-pink: #ff00ff;
            --text-primary: #ffffff;
            --text-secondary: #b0b0b0;
            --border-glass: rgba(255, 255, 255, 0.2);
            --shadow-neon: 0 0 20px rgba(0, 212, 255, 0.5);
            --shadow-glow: 0 0 30px rgba(139, 92, 246, 0.4);
        }
        * { box-sizing: border-box; }
        body { 
            background: linear-gradient(135deg, var(--bg-dark) 0%, #1a1a2e 50%, #16213e 100%);
            color: var(--text-primary);
            font-family: 'Segoe UI', -apple-system, sans-serif;
            min-height: 100vh;
            overflow-x: hidden;
        }
        .navbar {
            background: rgba(10, 10, 10, 0.95) !important;
            backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border-glass);
            box-shadow: 0 8px 32px rgba(0,0,0,0.3);
        }
        .navbar-brand {
            font-size: 1.8rem;
            font-weight: 800;
            background: linear-gradient(45deg, var(--neon-cyan), var(--neon-purple));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-shadow: none;
            letter-spacing: -0.5px;
        }
        .nav-link {
            color: var(--text-secondary) !important;
            font-weight: 500;
            padding: 0.75rem 1.25rem !important;
            border-radius: 12px;
            margin: 0 4px;
            position: relative;
            overflow: hidden;
        }
        .nav-link::before {
            content: '';
            position: absolute;
            top: 0; left: -100%;
            width: 100%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(0,212,255,0.2), transparent);
            transition: 0.5s;
        }
        .nav-link:hover::before { left: 100%; }
        .nav-link:hover {
            color: var(--text-primary) !important;
            background: var(--bg-glass);
            box-shadow: var(--shadow-neon);
            transform: translateY(-2px);
        }
        .card { 
            background: var(--bg-glass);
            backdrop-filter: blur(20px);
            border: 1px solid var(--border-glass);
            border-radius: 24px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.4);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 30px 60px rgba(0,0,0,0.5), var(--shadow-glow);
            border-color: var(--neon-cyan);
        }
        .btn {
            border: none;
            border-radius: 16px;
            font-weight: 600;
            padding: 0.8rem 2rem;
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }
        .btn::before {
            content: '';
            position: absolute;
            top: 0; left: -100%;
            width: 100%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: 0.5s;
        }
        .btn:hover::before { left: 100%; }
        .btn-primary { 
            background: linear-gradient(45deg, var(--neon-cyan), #00b8ff);
            box-shadow: 0 4px 15px rgba(0,212,255,0.4);
        }
        .btn-primary:hover { 
            box-shadow: 0 6px 25px rgba(0,212,255,0.6);
            transform: translateY(-2px);
        }
        .btn-success { 
            background: linear-gradient(45deg, #10ff00, #00cc66);
            box-shadow: 0 4px 15px rgba(16,255,0,0.4);
        }
        .btn-warning { 
            background: linear-gradient(45deg, var(--neon-pink), #ff4081);
            box-shadow: 0 4px 15px rgba(255,0,255,0.4);
        }
        .btn-danger { 
            background: linear-gradient(45deg, #ff4757, #ff3742);
            box-shadow: 0 4px 15px rgba(255,71,87,0.4);
        }
        .form-control, .form-select, .form-select {
            background: rgba(255,255,255,0.08);
            border: 2px solid rgba(255,255,255,0.1);
            color: var(--text-primary);
            border-radius: 16px;
            padding: 1rem 1.25rem;
            transition: all 0.3s ease;
        }
        .form-control:focus, .form-select:focus {
            background: rgba(255,255,255,0.12);
            border-color: var(--neon-cyan);
            box-shadow: 0 0 0 0.25rem rgba(0,212,255,0.2), var(--shadow-neon);
            color: var(--text-primary);
        }
        .form-control::placeholder { color: var(--text-secondary); }
        .table {
            background: var(--bg-glass);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            border: none;
            overflow: hidden;
        }
        .table thead th {
            background: linear-gradient(45deg, var(--neon-purple), var(--neon-cyan));
            color: white !important;
            font-weight: 700;
            border: none;
            position: sticky;
            top: 0;
            z-index: 10;
        }
        .table tbody tr {
            transition: all 0.2s ease;
        }
.table tbody tr:hover {
            background: rgba(0,212,255,0.1);
            transform: scale(1.01);
        }
table tbody td .form-control,
        table tbody td input[type="text"], 
        table tbody td input[type="password"], 
        table tbody td input:not([type="submit"]), 
        table tbody td input[readonly], 
        table tbody td input:disabled,
        table tbody td input[type="text"][readonly], 
        table tbody td input[type="text"]:disabled
        {
            background: rgba(0,0,0,0.7) !important;
            color: white !important !important;
            -webkit-text-fill-color: white !important;
            text-shadow: 0 0 1px rgba(255,255,255,0.5) !important;
            border: 2px solid var(--neon-cyan) !important;
            border-radius: 8px !important;
        }
        table tbody td .form-control:focus,
        table tbody td input:focus {
            color: white !important;
            -webkit-text-fill-color: white !important;
        }
        .table td * {
            color: white !important;
        }
        .table td {
            color: white !important;
        }
.table input::placeholder, .table .form-control::placeholder, .table input[readonly]::placeholder, .table input:disabled::placeholder {
            color: #ccc !important;
        }
.table *, .table td, .table th, .table tr, .table b, .table input[value] {
            color: var(--text-primary) !important;
        }
        .table td {
            color: white !important;
        }
        .table th {
            color: white !important;
        }
        .input-group-text {
            background: rgba(255,255,255,0.1) !important;
            color: var(--neon-cyan) !important;
            border-color: var(--border-glass) !important;
        }
        .alert {
            border: none;
            border-radius: 20px;
            backdrop-filter: blur(15px);
        }
        .badge {
            border-radius: 20px;
            padding: 0.6em 1.2em;
            font-weight: 600;
            background: linear-gradient(45deg, var(--neon-cyan), var(--neon-purple));
        }
        .container { max-width: 1200px; }
        @media (max-width: 768px) {
            .navbar-brand { font-size: 1.4rem; }
            .card { margin-bottom: 1.5rem; border-radius: 20px; }
            .btn { padding: 0.75rem 1.5rem; font-size: 0.95rem; }
        }
        .glass-divider { height: 1px; background: var(--border-glass); margin: 2rem 0; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-graduation-cap me-2"></i>ASPIRASI SARANA
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <i class="fas fa-bars text-neon-cyan fs-4"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <?php if(!isset($_SESSION['role'])): ?>
                        <li class="nav-item"><a class="nav-link" href="?page=login"><i class="fas fa-sign-in-alt me-1"></i>Login</a></li>
                        <li class="nav-item"><a class="nav-link" href="?page=register"><i class="fas fa-user-plus me-1"></i>Daftar Siswa</a></li>
                    <?php endif; ?>
                    <?php if(isset($_SESSION['role'])): ?>
                        <?php if($_SESSION['role']=="siswa"): ?>
                            <li class="nav-item"><a class="nav-link" href="?page=form"><i class="fas fa-edit me-1"></i>Input Aspirasi</a></li>
                            <li class="nav-item"><a class="nav-link" href="?page=histori"><i class="fas fa-history me-1"></i>Histori</a></li>
                        <?php else: ?>
                            <li class="nav-item"><a class="nav-link" href="?page=aspirasi"><i class="fas fa-file-alt me-1"></i>Laporan</a></li>
                            <li class="nav-item"><a class="nav-link" href="?page=kategori"><i class="fas fa-tags me-1"></i>Kategori</a></li>
                            <li class="nav-item"><a class="nav-link" href="?page=siswa"><i class="fas fa-users me-1"></i>Siswa</a></li>
                            <li class="nav-item"><a class="nav-link" href="?page=user_admin"><i class="fas fa-user-shield me-1"></i>Admin</a></li>
                        <?php endif; ?>
                    <?php endif; ?>
                </ul>
                <?php if(isset($_SESSION['role'])): ?>
                    <div class="d-flex align-items-center">
                        <span class="me-3 fw-semibold text-neon-cyan">Halo, <b><?= $_SESSION['user'] ?></b></span>
                        <a href="?page=logout" class="btn btn-danger">
                            <i class="fas fa-sign-out-alt me-1"></i>Logout
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <div class="container">

