<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Visitation Tracking System</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo e(asset('css/app.css')); ?>">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
        }
        
        /* Animated Background Gradient */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
            background-size: 400% 400%;
            animation: gradientShift 15s ease infinite;
            z-index: -1;
        }
        
        @keyframes  gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        
        /* Header Section */
        .header-section {
            text-align: center;
            padding: 2rem 0 1rem;
            position: relative;
            z-index: 100;
        }
        
        .header-title {
            color: white;
            font-weight: 700;
            font-size: 2.5rem;
            text-shadow: 0 4px 6px rgba(0,0,0,0.3);
            margin-bottom: 0.5rem;
            animation: fadeInDown 1s ease-out;
        }
        
        .header-subtitle {
            color: rgba(255,255,255,0.9);
            font-size: 1rem;
            font-weight: 300;
            text-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }
        
        @keyframes  fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* Logo Styles */
        .logo-container {
            display: flex;
            justify-content: center;
            margin-bottom: 1.5rem;
            animation: scaleIn 0.8s ease-out;
        }
        
        .logo-img {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 5px solid rgba(255,255,255,0.3);
            box-shadow: 0 8px 16px rgba(0,0,0,0.3);
            transition: transform 0.3s ease;
        }
        
        .logo-img:hover {
            transform: scale(1.1) rotate(5deg);
        }
        
        @keyframes  scaleIn {
            from {
                opacity: 0;
                transform: scale(0.5);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }
        
        /* Navbar Styles */
        .navbar {
            background: rgba(255,255,255,0.95) !important;
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            border-radius: 15px;
            margin: 0 auto 2rem;
            max-width: 95%;
            animation: slideDown 0.8s ease-out;
            position: relative;
            z-index: 100;
        }
        
        @keyframes  slideDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .navbar-nav .nav-link {
            color: #667eea !important;
            font-weight: 500;
            padding: 0.5rem 1rem !important;
            margin: 0 0.25rem;
            border-radius: 8px;
            transition: all 0.3s ease;
            position: relative;
        }
        
        .navbar-nav .nav-link:hover {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white !important;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102,126,234,0.4);
        }
        
        .navbar-nav .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 0;
            height: 2px;
            background: #667eea;
            transition: all 0.3s ease;
            transform: translateX(-50%);
        }
        
        .navbar-nav .nav-link:hover::after {
            width: 80%;
        }
        
        .dropdown-menu {
            border: none;
            box-shadow: 0 8px 24px rgba(0,0,0,0.15);
            border-radius: 12px;
            animation: slideDown 0.3s ease;
            min-width: 200px;
            padding: 0.5rem;
        }
        
        /* Center dropdowns relative to their parent */
        .nav-item.dropdown {
            position: relative;
        }
        
        .nav-item.dropdown .dropdown-menu {
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            margin-top: 0.5rem;
        }
        
        /* Admin dropdown stays on the right */
        .nav-item.dropdown .dropdown-menu-end {
            left: auto;
            right: 0;
            transform: none;
        }
        
        @keyframes  slideDown {
            from { 
                opacity: 0; 
                transform: translateX(-50%) translateY(-10px);
            }
            to { 
                opacity: 1; 
                transform: translateX(-50%) translateY(0);
            }
        }
        
        /* Animation for right-aligned dropdown */
        .dropdown-menu-end {
            animation: slideDownRight 0.3s ease;
        }
        
        @keyframes  slideDownRight {
            from { 
                opacity: 0; 
                transform: translateY(-10px);
            }
            to { 
                opacity: 1; 
                transform: translateY(0);
            }
        }
        
        .dropdown-item {
            padding: 0.75rem 1.5rem;
            transition: all 0.3s ease;
            border-radius: 8px;
            margin: 0.25rem;
            text-align: center;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }
        
        .dropdown-item i {
            font-size: 1.1rem;
        }
        
        .dropdown-item:hover {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            transform: scale(1.05);
        }
        
        .dropdown-item:active {
            background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
        }
        
        .dropdown-divider {
            margin: 0.5rem 0;
            border-color: rgba(102,126,234,0.2);
        }
        
        /* Admin Avatar */
        .admin-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #667eea;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
            cursor: pointer;
        }
        
        .admin-avatar:hover {
            transform: scale(1.15);
            border-color: #764ba2;
            box-shadow: 0 6px 20px rgba(102,126,234,0.5);
        }
        
        /* Admin Name Tooltip */
        .admin-info {
            position: relative;
        }
        
        .admin-name-tooltip {
            position: absolute;
            bottom: -45px;
            right: 0;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 0.65rem 1.25rem;
            border-radius: 12px;
            font-size: 0.9rem;
            font-weight: 600;
            white-space: nowrap;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.3s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            box-shadow: 0 8px 25px rgba(0,0,0,0.3);
            z-index: 10000;
            pointer-events: none;
        }
        
        .admin-name-tooltip::before {
            content: '';
            position: absolute;
            top: -8px;
            right: 15px;
            width: 0;
            height: 0;
            border-left: 8px solid transparent;
            border-right: 8px solid transparent;
            border-bottom: 8px solid #667eea;
        }
        
        .admin-name-tooltip i {
            margin-right: 0.5rem;
            animation: pulse 1.5s ease-in-out infinite;
        }
        
        @keyframes  pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }
        
        .admin-info:hover .admin-name-tooltip {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }
        
        /* Content Wrapper */
        .content-wrapper {
            position: relative;
            z-index: 10;
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 1rem 2rem;
            animation: fadeInUp 1s ease-out;
        }
        
        @keyframes  fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* Alert Styles */
        .alert {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            animation: slideInRight 0.5s ease-out;
        }
        
        @keyframes  slideInRight {
            from {
                opacity: 0;
                transform: translateX(50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        .alert-success {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            color: white;
        }
        
        .alert-danger {
            background: linear-gradient(135deg, #eb3349 0%, #f45c43 100%);
            color: white;
        }
        
        /* Card Enhancements */
        .card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            backdrop-filter: blur(10px);
            background: rgba(255,255,255,0.95);
            transition: all 0.3s ease;
            overflow: hidden;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.3);
        }
        
        .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 1.5rem;
            font-weight: 600;
        }
        
        /* Button Enhancements */
        .btn {
            border-radius: 10px;
            padding: 0.6rem 1.5rem;
            font-weight: 500;
            transition: all 0.3s ease;
            border: none;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102,126,234,0.4);
        }
        
        .btn-success {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        }
        
        .btn-danger {
            background: linear-gradient(135deg, #eb3349 0%, #f45c43 100%);
        }
        
        .btn-warning {
            background: linear-gradient(135deg, #f2994a 0%, #f2c94c 100%);
        }
        
        /* Form Enhancements */
        .form-control, .form-select {
            border: 2px solid rgba(102,126,234,0.2);
            border-radius: 10px;
            padding: 0.75rem;
            transition: all 0.3s ease;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.25rem rgba(102,126,234,0.25);
        }
        
        /* Table Styles */
        .table {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        
        .table thead {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .table tbody tr {
            transition: all 0.3s ease;
        }
        
        .table tbody tr:hover {
            background: rgba(102,126,234,0.1);
            transform: scale(1.01);
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .header-title {
                font-size: 1.8rem;
            }
            
            .logo-img {
                width: 90px;
                height: 90px;
            }
            
            .navbar {
                border-radius: 10px;
            }
        }
    </style>
</head>
<body>
    <div id="tsparticles"></div>
    
    <!-- Header Section -->
    <div class="header-section">
        <div class="logo-container">
            <img src="<?php echo e(asset('assets/system.jpg')); ?>" alt="Security Logo" class="logo-img">
        </div>
        <h1 class="header-title">
            <i class="bi bi-shield-check"></i> Visitation Tracking System
        </h1>
        <p class="header-subtitle">Secure & Smart Visitor Management</p>
    </div>

    <!-- Modern Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container-fluid">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo e(route('residents.index')); ?>">
                            <i class="bi bi-people-fill"></i> Residents
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="visitorDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-badge"></i> Visitors
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="visitorDropdown">
                            <li><a class="dropdown-item" href="<?php echo e(route('visitors.create')); ?>">
                                <i class="bi bi-box-arrow-in-right"></i> Sign In
                            </a></li>
                            <li><a class="dropdown-item" href="<?php echo e(route('visitors.sign-out')); ?>">
                                <i class="bi bi-box-arrow-left"></i> Sign Out
                            </a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo e(route('dashboard')); ?>">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                    </li>
                    <?php if(session('is_admin')): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="reportsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-graph-up"></i> Reports
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="reportsDropdown">
                            <li><a class="dropdown-item" href="<?php echo e(route('reports.weekly')); ?>">
                                <i class="bi bi-calendar-week"></i> Weekly Report
                            </a></li>
                            <li><a class="dropdown-item" href="<?php echo e(route('reports.monthly')); ?>">
                                <i class="bi bi-calendar-month"></i> Monthly Report
                            </a></li>
                        </ul>
                    </li>
                    <?php endif; ?>
                </ul>
                <ul class="navbar-nav">
                    <?php if(session('is_admin')): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link d-flex align-items-center admin-info" href="#" id="adminMenu" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <?php if(session('admin_photo')): ?>
                                    <img id="adminAvatarImg" src="<?php echo e(session('admin_photo')); ?>" alt="Admin" class="admin-avatar" title="Logged in as <?php echo e(session('admin_name', 'Admin')); ?>" onerror="this.style.display='none'; var f=document.getElementById('adminAvatarFallback'); if(f) f.style.display='inline-block';">
                                    <svg id="adminAvatarFallback" width="40" height="40" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="admin-avatar" title="Logged in as <?php echo e(session('admin_name', 'Admin')); ?>" style="display:none">
                                        <rect width="24" height="24" rx="12" fill="url(#adminGradient)" />
                                        <defs>
                                            <linearGradient id="adminGradient" x1="0%" y1="0%" x2="100%" y2="100%">
                                                <stop offset="0%" style="stop-color:#667eea;stop-opacity:1" />
                                                <stop offset="100%" style="stop-color:#764ba2;stop-opacity:1" />
                                            </linearGradient>
                                        </defs>
                                        <path d="M12 12c1.657 0 3-1.567 3-3.5S13.657 5 12 5 9 6.567 9 8.5 10.343 12 12 12z" fill="#fff"/>
                                        <path d="M6 18c0-2.5 3-4 6-4s6 1.5 6 4v1H6v-1z" fill="#fff"/>
                                    </svg>
                                <?php else: ?>
                                    <svg id="adminAvatarFallback" width="40" height="40" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="admin-avatar" title="Logged in as <?php echo e(session('admin_name', 'Admin')); ?>">
                                        <rect width="24" height="24" rx="12" fill="url(#adminGradient)" />
                                        <defs>
                                            <linearGradient id="adminGradient" x1="0%" y1="0%" x2="100%" y2="100%">
                                                <stop offset="0%" style="stop-color:#667eea;stop-opacity:1" />
                                                <stop offset="100%" style="stop-color:#764ba2;stop-opacity:1" />
                                            </linearGradient>
                                        </defs>
                                        <path d="M12 12c1.657 0 3-1.567 3-3.5S13.657 5 12 5 9 6.567 9 8.5 10.343 12 12 12z" fill="#fff"/>
                                        <path d="M6 18c0-2.5 3-4 6-4s6 1.5 6 4v1H6v-1z" fill="#fff"/>
                                    </svg>
                                <?php endif; ?>
                                <div class="admin-name-tooltip">
                                    <i class="bi bi-person-circle"></i>
                                    <?php echo e(session('admin_name', 'Admin')); ?>

                                </div>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="adminMenu">
                                <li><a class="dropdown-item" href="<?php echo e(route('admin.index')); ?>">
                                    <i class="bi bi-person-gear"></i> Manage Administrators
                                </a></li>
                                <li><a class="dropdown-item" href="<?php echo e(route('admin.create')); ?>">
                                    <i class="bi bi-person-plus"></i> Add Administrator
                                </a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="<?php echo e(route('logout')); ?>" class="m-0">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit" class="dropdown-item">
                                            <i class="bi bi-box-arrow-right"></i> Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo e(route('login')); ?>">
                                <i class="bi bi-shield-lock"></i> Admin Login
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Content Wrapper -->
    <div class="container content-wrapper">
        <?php if(session('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                <?php echo e(session('success')); ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        <?php if(session('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <?php echo e(session('error')); ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php echo $__env->yieldContent('content'); ?>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    
    <?php echo $__env->make('partials.terms_modal', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <?php echo $__env->yieldPushContent('scripts'); ?>
    <script src="<?php echo e(asset('js/app.js')); ?>"></script>

    <!-- tsParticles for animated background -->
    <script src="https://cdn.jsdelivr.net/npm/tsparticles@2/tsparticles.bundle.min.js"></script>
    <style>
        #tsparticles {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
            pointer-events: none;
        }
        
        /* Security icon animated background */
        #securityIcons {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
            pointer-events: none;
            overflow: hidden;
        }

        .sec-icon {
            position: absolute;
            width: 48px;
            height: 48px;
            opacity: 0.15;
            transform-origin: center;
            will-change: transform, opacity;
            filter: drop-shadow(0 2px 6px rgba(255,255,255,0.3));
        }

        @keyframes  floatAcross {
            0% { left: var(--start-x); top: var(--start-y); transform: scale(0.8) rotate(0deg); opacity: 0; }
            10% { opacity: 0.15; }
            50% { left: var(--mid-x); top: var(--mid-y); transform: scale(1) rotate(180deg); }
            90% { opacity: 0.15; }
            100% { left: var(--end-x); top: var(--end-y); transform: scale(0.8) rotate(360deg); opacity: 0; }
        }

        .bg-toggle {
            position: fixed;
            right: 1.5rem;
            bottom: 1.5rem;
            z-index: 9999;
            background: rgba(255,255,255,0.95);
            color: #667eea;
            border: none;
            padding: 0.75rem 1rem;
            border-radius: 50px;
            backdrop-filter: blur(10px);
            cursor: pointer;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            transition: all 0.3s ease;
        }

        .bg-toggle:hover {
            transform: scale(1.05);
            box-shadow: 0 6px 20px rgba(102,126,234,0.4);
            background: white;
        }
        
        .bg-toggle:active {
            transform: scale(0.98);
        }
    </style>

    <div id="securityIcons" aria-hidden="true"></div>
    <button id="bgToggle" class="bg-toggle" title="Toggle background visuals">
        <i class="bi bi-stars"></i> <span id="bgToggleText">Icons</span>
    </button>

    <script>
        // Initialize tsParticles
        tsParticles.load('tsparticles', {
            fpsLimit: 60,
            background: { color: 'transparent' },
            particles: {
                number: { value: 60, density: { enable: true, area: 800 } },
                color: { value: '#ffffff' },
                shape: { type: 'circle' },
                opacity: { value: 0.3, random: true },
                size: { value: { min: 1, max: 3 } },
                links: {
                    enable: true,
                    distance: 150,
                    color: '#ffffff',
                    opacity: 0.2,
                    width: 1
                },
                move: {
                    enable: true,
                    speed: 1,
                    direction: 'none',
                    random: true,
                    straight: false,
                    outModes: { default: 'out' }
                }
            },
            interactivity: {
                events: {
                    onHover: { enable: true, mode: 'grab' },
                    onClick: { enable: true, mode: 'push' }
                },
                modes: {
                    grab: { distance: 140, links: { opacity: 0.5 } },
                    push: { quantity: 4 }
                }
            },
            detectRetina: true
        });

        // Security icons animation
        (function(){
            const svgs = {
                shield: `<svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 2l7 3v5c0 5-3.8 9.7-7 12-3.2-2.3-7-7-7-12V5l7-3z" fill="white"/></svg>`,
                radar: `<svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="12" cy="12" r="10" stroke="white" stroke-width="1.5" fill="none"/><path d="M12 4a8 8 0 1 0 8 8" stroke="white" stroke-width="1.5"/></svg>`,
                pin: `<svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 2C8.1 2 5 5.1 5 9c0 5.3 7 13 7 13s7-7.7 7-13c0-3.9-3.1-7-7-7z" fill="white"/><circle cx="12" cy="9" r="2.5" fill="rgba(0,0,0,0.3)"/></svg>`,
                eye: `<svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 5C7 5 2.73 8.11 1 12.5 2.73 16.89 7 20 12 20s9.27-3.11 11-7.5C21.27 8.11 17 5 12 5z" fill="white"/><circle cx="12" cy="12.5" r="3" fill="rgba(0,0,0,0.3)"/></svg>`
            };

            const container = document.getElementById('securityIcons');
            const maxIcons = 15;

            function percentRand(min, max) { return (Math.random() * (max - min) + min).toFixed(2) + '%'; }

            function spawnIcon() {
                const keys = Object.keys(svgs);
                const type = keys[Math.floor(Math.random() * keys.length)];
                const el = document.createElement('div');
                el.className = 'sec-icon';
                el.innerHTML = svgs[type];

                const startX = percentRand(-10, 110);
                const startY = percentRand(-10, 110);
                const endX = percentRand(-10, 110);
                const endY = percentRand(-10, 110);
                const midX = ((parseFloat(startX) + parseFloat(endX)) / 2) + '%';
                const midY = ((parseFloat(startY) + parseFloat(endY)) / 2) + '%';

                el.style.left = startX;
                el.style.top = startY;
                el.style.setProperty('--start-x', startX);
                el.style.setProperty('--start-y', startY);
                el.style.setProperty('--end-x', endX);
                el.style.setProperty('--end-y', endY);
                el.style.setProperty('--mid-x', midX);
                el.style.setProperty('--mid-y', midY);

                const duration = Math.random() * 20 + 15;
                const delay = Math.random() * 5;
                el.style.animation = `floatAcross ${duration}s linear ${delay}s both`;

                const scale = (Math.random() * 0.8 + 0.6).toFixed(2);
                el.style.width = (48 * scale) + 'px';
                el.style.height = (48 * scale) + 'px';

                container.appendChild(el);
                setTimeout(() => { try { container.removeChild(el); } catch(e){} }, (duration + delay) * 1000 + 500);
            }

            function maintainIcons() {
                if (container.children.length < maxIcons) {
                    for (let i = container.children.length; i < maxIcons; i++) spawnIcon();
                }
            }

            setInterval(maintainIcons, 3000);
            maintainIcons();

            // Toggle functionality
            const toggle = document.getElementById('bgToggle');
            const toggleText = document.getElementById('bgToggleText');
            const particles = document.getElementById('tsparticles');
            const ICONS_KEY = 'vis-bg-mode';

            function setMode(mode) {
                if (mode === 'icons') {
                    container.style.display = 'block';
                    particles.style.display = 'none';
                    toggleText.textContent = 'Icons';
                } else {
                    container.style.display = 'none';
                    particles.style.display = 'block';
                    toggleText.textContent = 'Particles';
                }
                localStorage.setItem(ICONS_KEY, mode);
            }

            toggle.addEventListener('click', function(){
                const cur = localStorage.getItem(ICONS_KEY) || 'icons';
                setMode(cur === 'icons' ? 'particles' : 'icons');
            });

            setMode(localStorage.getItem(ICONS_KEY) || 'icons');
        })();
    </script>
</body>
</html><?php /**PATH C:\Users\ADB Lab3\Desktop\visitation\resources\views/layouts/app.blade.php ENDPATH**/ ?>