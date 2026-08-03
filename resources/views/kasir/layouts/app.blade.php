<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>

        @yield('title','Smart Bakery')

    </title>

    <!-- Bootstrap -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Bootstrap Icons -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
          rel="stylesheet">

    <!-- Google Font -->

    <link rel="preconnect"
          href="https://fonts.googleapis.com">

    <link rel="preconnect"
          href="https://fonts.gstatic.com"
          crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
          rel="stylesheet">

    <style>

    :root{

        --sidebar:#1B1D29;

        --sidebar2:#232636;

        --primary:#F59E0B;

        --primary-dark:#D97706;

        --success:#10B981;

        --danger:#EF4444;

        --white:#ffffff;

        --bg:#F8FAFC;

        --text:#374151;

        --text2:#6B7280;

        --border:#E5E7EB;

        --shadow:0 15px 35px rgba(0,0,0,.08);

        --radius:18px;

    }

    *{

        margin:0;

        padding:0;

        box-sizing:border-box;

        font-family:'Poppins',sans-serif;

    }

    body{

        background:var(--bg);

        overflow-x:hidden;

        color:var(--text);

    }

    a{

        text-decoration:none;

    }

    img{

        max-width:100%;

    }

    /* ===========================================
                    SIDEBAR
    =========================================== */

    .sidebar{

        width:270px;

        height:100vh;

        position:fixed;

        top:0;

        left:0;

        background:linear-gradient(
            180deg,
            var(--sidebar),
            var(--sidebar2)
        );

        display:flex;

        flex-direction:column;

        justify-content:space-between;

        box-shadow:5px 0 25px rgba(0,0,0,.15);

        z-index:1000;

        overflow-y:auto;

    }

    .logo{

        padding:30px 25px;

        text-align:center;

        border-bottom:1px solid rgba(255,255,255,.08);

    }

    .logo-icon{

        width:70px;

        height:70px;

        margin:auto;

        border-radius:20px;

        background:linear-gradient(
            135deg,
            #f59e0b,
            #fbbf24
        );

        display:flex;

        align-items:center;

        justify-content:center;

        font-size:34px;

        color:white;

        box-shadow:0 10px 25px rgba(245,158,11,.35);

    }

    .logo h2{

        margin-top:18px;

        color:#fff;

        font-size:28px;

        font-weight:700;

    }

    .logo h2 span{

        color:#FBBF24;

    }

    .logo small{

        color:#9CA3AF;

        font-size:13px;

        letter-spacing:.4px;

    }
    /* ===========================================
                    SIDEBAR MENU
    =========================================== */

    .sidebar-menu{

        padding:20px 16px;

        display:flex;

        flex-direction:column;

        gap:8px;

    }

    .sidebar-menu .nav-link{

        display:flex;

        align-items:center;

        gap:15px;

        padding:15px 18px;

        color:#D1D5DB;

        border-radius:14px;

        transition:.25s;

        font-size:15px;

        font-weight:500;

    }

    .sidebar-menu .nav-link i{

        width:42px;

        height:42px;

        border-radius:12px;

        display:flex;

        align-items:center;

        justify-content:center;

        background:rgba(255,255,255,.05);

        font-size:18px;

        transition:.25s;

    }

    .sidebar-menu .nav-link:hover{

        background:rgba(245,158,11,.12);

        color:#fff;

        transform:translateX(5px);

    }

    .sidebar-menu .nav-link:hover i{

        background:var(--primary);

        color:#fff;

    }

    .sidebar-menu .nav-link.active{

        background:linear-gradient(
            90deg,
            var(--primary),
            var(--primary-dark)
        );

        color:#fff;

        box-shadow:0 10px 25px rgba(245,158,11,.35);

    }

    .sidebar-menu .nav-link.active i{

        background:#fff;

        color:var(--primary-dark);

    }

    /* ===========================================
                    SIDEBAR FOOTER
    =========================================== */

    .sidebar-footer{

        padding:20px;

        border-top:1px solid rgba(255,255,255,.08);

    }

    .profile-card{

        display:flex;

        align-items:center;

        gap:15px;

        background:rgba(255,255,255,.05);

        border-radius:16px;

        padding:15px;

    }

    .profile-avatar{

        width:55px;

        height:55px;

        border-radius:50%;

        background:linear-gradient(
            135deg,
            var(--primary),
            var(--primary-dark)
        );

        color:#fff;

        display:flex;

        align-items:center;

        justify-content:center;

        font-size:20px;

        font-weight:700;

    }

    .profile-info h6{

        color:#fff;

        margin:0;

        font-size:15px;

        font-weight:600;

    }

    .profile-info small{

        color:#9CA3AF;

        font-size:12px;

    }

    /* ===========================================
                    MAIN CONTENT
    =========================================== */

    .main-content{

        margin-left:270px;

        min-height:100vh;

        transition:.3s;

    }

    /* ===========================================
                    NAVBAR
    =========================================== */

    .navbar{

        height:80px;

        background:#fff;

        display:flex;

        align-items:center;

        justify-content:space-between;

        padding:0 30px;

        border-bottom:1px solid var(--border);

        box-shadow:0 5px 20px rgba(0,0,0,.05);

        position:sticky;

        top:0;

        z-index:999;

    }

    .navbar-title h3{

        font-size:24px;

        font-weight:700;

        color:var(--text);

        margin-bottom:3px;

    }

    .clock{

        font-size:13px;

        color:var(--text2);

    }

    .navbar-right{

        display:flex;

        align-items:center;

        gap:20px;

    }

    .user-box{

        display:flex;

        align-items:center;

        gap:12px;

    }

    .user-avatar{

        width:46px;

        height:46px;

        border-radius:50%;

        background:linear-gradient(
            135deg,
            var(--primary),
            var(--primary-dark)
        );

        color:#fff;

        display:flex;

        align-items:center;

        justify-content:center;

        font-weight:700;

    }

    .user-info{

        display:flex;

        flex-direction:column;

    }

    .user-info strong{

        font-size:14px;

        color:var(--text);

    }

    .user-info small{

        font-size:12px;

        color:var(--text2);

    }
    /* ===========================================
                    CONTENT
    =========================================== */

    .content{

        padding:30px;

    }

    /* ===========================================
                    CARD
    =========================================== */

    .card{

        border:none;

        border-radius:18px;

        background:#fff;

        box-shadow:0 10px 25px rgba(15,23,42,.06);

        overflow:hidden;

        transition:.3s;

    }

    .card:hover{

        transform:translateY(-3px);

        box-shadow:0 20px 40px rgba(15,23,42,.10);

    }

    .card-header{

        background:#fff;

        border-bottom:1px solid #f1f5f9;

        font-weight:600;

        padding:18px 22px;

    }

    .card-body{

        padding:22px;

    }

    /* ===========================================
                    BUTTON
    =========================================== */

    .btn{

        border-radius:12px;

        font-weight:600;

        transition:.25s;

    }

    .btn-primary{

        background:linear-gradient(
            135deg,
            var(--primary),
            var(--primary-dark)
        );

        border:none;

        color:#fff;

    }

    .btn-primary:hover{

        transform:translateY(-2px);

        box-shadow:0 12px 25px rgba(245,158,11,.30);

    }

    .btn-success{

        background:linear-gradient(
            135deg,
            #10B981,
            #059669
        );

        border:none;

    }

    .btn-success:hover{

        transform:translateY(-2px);

        box-shadow:0 12px 25px rgba(16,185,129,.30);

    }

    .btn-danger{

        background:linear-gradient(
            135deg,
            #EF4444,
            #DC2626
        );

        border:none;

    }

    .btn-danger:hover{

        transform:translateY(-2px);

        box-shadow:0 12px 25px rgba(239,68,68,.30);

    }

    .logout-btn{

        background:#EF4444;

        color:#fff;

        border:none;

        padding:10px 18px;

        border-radius:12px;

        font-weight:600;

        transition:.25s;

    }

    .logout-btn:hover{

        background:#DC2626;

        transform:translateY(-2px);

        color:#fff;

    }

    /* ===========================================
                    TABLE
    =========================================== */

    table{

        vertical-align:middle !important;

    }

    .table{

        margin-bottom:0;

    }

    .table thead{

        background:#F8FAFC;

    }

    .table thead th{

        color:#475569;

        font-size:14px;

        font-weight:600;

        border-bottom:2px solid #E5E7EB;

    }

    .table tbody td{

        border-color:#F1F5F9;

    }

    .table tbody tr:hover{

        background:#FAFAFA;

    }

    /* ===========================================
                    FORM
    =========================================== */

    .form-control,
    .form-select{

        border-radius:12px;

        border:1px solid #E5E7EB;

        padding:10px 15px;

        transition:.25s;

    }

    .form-control:focus,
    .form-select:focus{

        border-color:var(--primary);

        box-shadow:0 0 0 .2rem rgba(245,158,11,.15);

    }

    /* ===========================================
                    BADGE
    =========================================== */

    .badge{

        padding:8px 12px;

        border-radius:20px;

        font-size:12px;

        font-weight:600;

    }

    /* ===========================================
                    ALERT
    =========================================== */

    .alert{

        border:none;

        border-radius:14px;

        padding:16px 18px;

    }
    /* ===========================================
                    PRODUCT CARD
    =========================================== */

    .product-card{

        border:none;

        border-radius:20px;

        overflow:hidden;

        background:#fff;

        transition:.3s;

        box-shadow:0 10px 25px rgba(15,23,42,.06);

    }

    .product-card:hover{

        transform:translateY(-6px);

        box-shadow:0 20px 45px rgba(15,23,42,.12);

    }

    .product-card img{

        width:100%;

        height:180px;

        object-fit:cover;

    }

    .product-card .card-body{

        padding:18px;

    }

    .product-card h5{

        font-size:18px;

        font-weight:600;

        color:var(--text);

        margin-bottom:8px;

    }

    .product-card p{

        color:var(--text2);

        font-size:14px;

        min-height:42px;

    }

    .price{

        font-size:24px;

        font-weight:700;

        color:#10B981;

    }

    /* ===========================================
                    KERANJANG
    =========================================== */

    .cart-card{

        position:sticky;

        top:95px;

        border-radius:20px;

    }

    .total-box{

        background:linear-gradient(
            135deg,
            #10B981,
            #059669
        );

        color:#fff;

        border-radius:18px;

        padding:22px;

        box-shadow:0 15px 30px rgba(16,185,129,.25);

    }

    .total-box h4,
    .total-box h3{

        color:#fff;

        margin:0;

    }

    /* ===========================================
                    DASHBOARD CARD
    =========================================== */

    .stats-card{

        border-radius:18px;

        padding:22px;

        background:#fff;

        box-shadow:0 10px 25px rgba(15,23,42,.06);

        display:flex;

        justify-content:space-between;

        align-items:center;

        transition:.3s;

    }

    .stats-card:hover{

        transform:translateY(-4px);

    }

    .stats-card h3{

        font-size:30px;

        font-weight:700;

        margin:0;

    }

    .stats-card p{

        margin:0;

        color:var(--text2);

    }

    .stats-icon{

        width:65px;

        height:65px;

        border-radius:18px;

        display:flex;

        align-items:center;

        justify-content:center;

        font-size:28px;

        color:#fff;

        background:linear-gradient(
            135deg,
            var(--primary),
            var(--primary-dark)
        );

    }

    /* ===========================================
                    PROGRESS
    =========================================== */

    .progress{

        height:10px;

        border-radius:30px;

        background:#E5E7EB;

    }

    .progress-bar{

        border-radius:30px;

    }

    /* ===========================================
                    SCROLLBAR
    =========================================== */

    ::-webkit-scrollbar{

        width:8px;

    }

    ::-webkit-scrollbar-track{

        background:#F1F5F9;

    }

    ::-webkit-scrollbar-thumb{

        background:#CBD5E1;

        border-radius:10px;

    }

    ::-webkit-scrollbar-thumb:hover{

        background:#94A3B8;

    }

    /* ===========================================
                    RESPONSIVE
    =========================================== */

    @media(max-width:991px){

        .sidebar{

            left:-270px;

        }

        .main-content{

            margin-left:0;

        }

        .navbar{

            padding:15px;

        }

        .content{

            padding:20px;

        }

        .cart-card{

            position:relative;

            top:0;

            margin-top:20px;

        }

    }

    </style>

    @stack('styles')

</head>
<body>

<div class="sidebar">

    <!-- ==========================
            LOGO
    =========================== -->

    <div>

        <div class="logo">

            <div class="logo-icon">

                <i class="bi bi-shop"></i>

            </div>

            <h2>

                Smart <span>Bakery</span>

            </h2>

            <small>

                AI Point of Sales

            </small>

        </div>

        <!-- ==========================
                MENU
        =========================== -->

        <div class="sidebar-menu">

            <a href="{{ route('kasir.dashboard') }}"
               class="nav-link {{ request()->routeIs('kasir.dashboard') ? 'active' : '' }}">

                <i class="bi bi-speedometer2"></i>

                <span>Dashboard</span>

            </a>

            <a href="{{ route('kasir.transaksi') }}"
               class="nav-link {{ request()->routeIs('kasir.transaksi*') ? 'active' : '' }}">

                <i class="bi bi-cart3"></i>

                <span>Transaksi</span>

            </a>

            <a href="{{ route('kasir.pembayaran') }}"
               class="nav-link {{ request()->routeIs('kasir.pembayaran*') ? 'active' : '' }}">

                <i class="bi bi-credit-card"></i>

                <span>Pembayaran</span>

            </a>

            <a href="{{ route('kasir.riwayat') }}"
               class="nav-link {{ request()->routeIs('kasir.riwayat*') ? 'active' : '' }}">

                <i class="bi bi-clock-history"></i>

                <span>Riwayat</span>

            </a>

            <a href="{{ route('kasir.rekomendasi') }}"
               class="nav-link {{ request()->routeIs('kasir.rekomendasi*') ? 'active' : '' }}">

                <i class="bi bi-robot"></i>

                <span>AI Rekomendasi</span>

            </a>

        </div>

    </div>

    <!-- ==========================
            PROFILE
    =========================== -->

    <div class="sidebar-footer">

        <div class="profile-card">

            <div class="profile-avatar">

                {{ strtoupper(substr(auth()->user()->name,0,1)) }}

            </div>

            <div class="profile-info">

                <h6>

                    {{ auth()->user()->name }}

                </h6>

                <small>

                    Kasir Smart Bakery

                </small>

            </div>

        </div>

    </div>

</div>

<!-- ===================================
            MAIN CONTENT
=================================== -->

<div class="main-content">

    <!-- ==========================
            NAVBAR
    =========================== -->

    <nav class="navbar">

        <div class="navbar-title">

            <h3>

                @yield('title','Dashboard')

            </h3>

            <div
                class="clock"
                id="clock">

            </div>

        </div>

        <div class="navbar-right">

            <div class="user-box">

                <div class="user-avatar">

                    {{ strtoupper(substr(auth()->user()->name,0,1)) }}

                </div>

                <div class="user-info">

                    <strong>

                        {{ auth()->user()->name }}

                    </strong>

                    <small>

                        Kasir Smart Bakery

                    </small>

                </div>

            </div>

            <form action="{{ route('logout') }}"
                  method="POST">

                @csrf

                <button class="logout-btn">

                    <i class="bi bi-box-arrow-right"></i>

                    Logout

                </button>

            </form>

        </div>

    </nav>

    <!-- ==========================
            CONTENT
    =========================== -->

    <div class="content">

        @yield('content')

    </div>
        <!-- End Content -->

</div>
<!-- End Main Content -->

<!-- ==========================
        BOOTSTRAP JS
========================== -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- ==========================
        REALTIME CLOCK
========================== -->

<script>

function updateClock(){

    const now = new Date();

    const tanggal = now.toLocaleDateString('id-ID',{

        weekday:'long',

        day:'2-digit',

        month:'long',

        year:'numeric'

    });

    const jam = now.toLocaleTimeString('id-ID');

    document.getElementById('clock').innerHTML =

        tanggal + " | " + jam;

}

updateClock();

setInterval(updateClock,1000);

</script>

<!-- ==========================
        GLOBAL SCRIPT
========================== -->

<script>

document.addEventListener("DOMContentLoaded",function(){

    // Tooltip Bootstrap

    const tooltipTriggerList = [].slice.call(

        document.querySelectorAll('[data-bs-toggle="tooltip"]')

    );

    tooltipTriggerList.map(function (tooltipTriggerEl) {

        return new bootstrap.Tooltip(tooltipTriggerEl);

    });

});

</script>

@stack('scripts')

</body>

</html>