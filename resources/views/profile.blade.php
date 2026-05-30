@php
$trips = \App\Models\TripPlanner::where('user_id', Auth::id())
            ->latest()
            ->get();
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Destinalytics Profile</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:'Poppins',sans-serif;
    background:#f4f1ec;
    color:#1f2937;
}

/* NAVBAR */

.navbar-custom{
    background:#e8e3dc;
    padding:16px 35px;

    display:flex;
    align-items:center;

    position:sticky;
    top:0;
    z-index:999;
}

.logo{
    display:flex;
    align-items:center;
    gap:12px;

    font-size:22px;
    font-weight:700;
}

.logo img{
    width:42px;
}

.nav-center{
    position:absolute;
    left:50%;
    transform:translateX(-50%);
}

.nav-links a{
    margin:0 16px;
    text-decoration:none;
    color:#374151;
    font-weight:600;
}

.nav-links a.active{
    color:#f97316;
}

.profile-mini{
    margin-left:auto;
}

.profile-mini img{
    width:42px;
    height:42px;
    border-radius:50%;
    object-fit:cover;
    border:2px solid white;
}

/* PAGE */

.page{
    padding:30px;
}

/* HERO */

.profile-hero{
    background:
    linear-gradient(135deg,#111827,#1f2937);

    border-radius:35px;

    padding:40px;

    display:flex;
    justify-content:space-between;
    align-items:center;

    color:white;

    position:relative;
    overflow:hidden;

    margin-bottom:30px;
}

.profile-hero::before{
    content:'';
    position:absolute;

    width:400px;
    height:400px;

    background:rgba(255,255,255,0.04);

    border-radius:50%;

    top:-120px;
    right:-80px;
}

.profile-left{
    display:flex;
    align-items:center;
    gap:25px;

    position:relative;
    z-index:2;
}

.profile-left img{
    width:120px;
    height:120px;
    border-radius:50%;
    object-fit:cover;
    border:5px solid rgba(255,255,255,0.2);
}

.profile-info h1{
    font-size:40px;
    margin-bottom:8px;
}

.profile-info p{
    color:#d1d5db;
    margin-bottom:18px;
}

.badges{
    display:flex;
    gap:12px;
    flex-wrap:wrap;
}

.badge{
    background:rgba(255,255,255,0.12);
    padding:10px 18px;
    border-radius:999px;
    font-size:14px;
}

.hero-stats{
    display:flex;
    gap:18px;

    position:relative;
    z-index:2;
}

.stat-box{
    background:rgba(255,255,255,0.08);
    backdrop-filter:blur(10px);

    padding:25px;

    border-radius:24px;

    width:160px;

    text-align:center;
}

.stat-box h2{
    font-size:34px;
    margin-bottom:5px;
}

.stat-box p{
    color:#d1d5db;
    font-size:14px;
}

/* GRID */

.dashboard-grid{
    display:grid;
    grid-template-columns:2fr 1fr;
    gap:25px;
}

.left-grid,
.right-grid{
    display:flex;
    flex-direction:column;
    gap:25px;
}

.card{
    background:white;
    border-radius:30px;
    padding:28px;

    box-shadow:
    0 10px 30px rgba(0,0,0,0.05);
}

.section-title{
    display:flex;
    justify-content:space-between;
    align-items:center;

    margin-bottom:25px;
}

.section-title h2{
    font-size:24px;
}

.section-title span{
    color:#f97316;
    font-size:14px;
    font-weight:600;
}

/* UPCOMING TRIPS */

.trip-card{
    background:#faf7f2;
    border-radius:24px;
    padding:20px;

    display:flex;
    justify-content:space-between;
    align-items:center;

    margin-bottom:18px;

    transition:0.3s;
}

.trip-card:hover{
    transform:translateY(-4px);
}

.trip-left{
    display:flex;
    gap:18px;
    align-items:center;
}

.trip-left img{
    width:110px;
    height:90px;
    border-radius:18px;
    object-fit:cover;
}

.trip-details h3{
    margin-bottom:8px;
}

.trip-details p{
    color:#6b7280;
    font-size:14px;
    margin-bottom:6px;
}

.trip-badge{
    background:#ffedd5;
    color:#ea580c;

    padding:8px 14px;
    border-radius:999px;

    font-size:13px;
    font-weight:600;
}

/* INSIGHTS */

.insight-grid{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:18px;
}

.insight-box{
    background:#f8fafc;
    padding:24px;
    border-radius:24px;

    text-align:center;
}

.insight-box i{
    font-size:26px;
    margin-bottom:15px;
    color:#f97316;
}

.insight-box h3{
    font-size:28px;
    margin-bottom:8px;
}

.insight-box p{
    color:#6b7280;
    font-size:14px;
}

/* FAVORITES */

.favorite-item{
    display:flex;
    align-items:center;
    gap:15px;

    margin-bottom:18px;

    background:#faf7f2;
    padding:14px;
    border-radius:20px;
}

.favorite-item img{
    width:75px;
    height:75px;
    border-radius:18px;
    object-fit:cover;
}

.favorite-details h4{
    margin-bottom:5px;
}

.favorite-details p{
    font-size:13px;
    color:#6b7280;
    margin-bottom:8px;
}

.stars{
    color:#f59e0b;
    font-size:13px;
}

/* SPENDING */

.spending-box{
    background:linear-gradient(135deg,#f97316,#fb923c);
    color:white;

    border-radius:28px;

    padding:28px;
}

.spending-box h2{
    font-size:42px;
    margin:15px 0;
}

.progress-area{
    margin-top:25px;
}

.progress-item{
    margin-bottom:18px;
}

.progress-top{
    display:flex;
    justify-content:space-between;
    margin-bottom:8px;
}

.progress-bar{
    width:100%;
    height:10px;

    background:rgba(255,255,255,0.25);

    border-radius:999px;
    overflow:hidden;
}

.progress-fill{
    height:100%;
    background:white;
    border-radius:999px;
}

/* QUICK ACTION */

.quick-actions{
    display:grid;
    grid-template-columns:repeat(2,1fr);
    gap:15px;
}

.action-btn{
    background:#111827;
    color:white;

    border:none;
    border-radius:22px;

    padding:18px;

    font-family:'Poppins',sans-serif;
    font-weight:600;

    cursor:pointer;
    transition:0.3s;

    .logout-btn{
    width:100%;
    background:#dc2626;
}

.logout-btn:hover{
    background:#b91c1c;
}
}

.action-btn:hover{
    background:#f97316;
    transform:translateY(-3px);
}

.logout-top-btn{

    width:100%;

    border:none;

    background:
    linear-gradient(135deg,#dc2626,#b91c1c);

    color:white;

    padding:18px;

    border-radius:22px;

    font-family:'Poppins',sans-serif;
    font-size:16px;
    font-weight:600;

    cursor:pointer;

    display:flex;
    align-items:center;
    justify-content:center;
    gap:12px;

    transition:0.3s;
}

.logout-top-btn:hover{

    transform:translateY(-3px);

    box-shadow:
    0 15px 25px rgba(220,38,38,0.3);
}

/* MOBILE */

@media(max-width:1100px){

    .dashboard-grid{
        grid-template-columns:1fr;
    }

    .hero-stats{
        flex-wrap:wrap;
    }

    .profile-hero{
        flex-direction:column;
        align-items:flex-start;
        gap:30px;
    }
}

@media(max-width:768px){

    .insight-grid{
        grid-template-columns:1fr;
    }

    .profile-left{
        flex-direction:column;
        align-items:flex-start;
    }

    .trip-card{
        flex-direction:column;
        align-items:flex-start;
        gap:18px;
    }

    .trip-left{
        flex-direction:column;
        align-items:flex-start;
    }
}

    .history-section{
    margin-top:40px;
}

.history-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:20px;
}

.history-card{
    background:white;
    padding:20px;
    border-radius:20px;
    text-decoration:none;
    color:#333;
    box-shadow:0 8px 20px rgba(0,0,0,0.05);
    transition:0.3s;
}

.history-card:hover{
    transform:translateY(-5px);
    box-shadow:0 12px 24px rgba(0,0,0,0.1);
}
/* =========================
   FOOTER
========================= */

.footer{
    margin-top:50px;
    background:#222;
    color:white;
    text-align:center;
    padding:25px;
}

.footer p{
    margin:8px 0;
    font-size:14px;
    color:#ddd;
}

.footer a{
    color:orange;
    text-decoration:none;
    font-weight:600;
}

.footer a:hover{
    text-decoration:underline;
}

.footer-logos{
    display:flex;
    justify-content:center;
    gap:20px;
    flex-wrap:wrap;
    margin-top:12px;
}
</style>
</head>
<body>

<!-- NAVBAR -->
<div class="navbar-custom">

    <div class="logo">
        <img src="{{ asset('assets/img/icons/logo.png') }}">
        Destinalytics
    </div>

    <div class="nav-center">
        <div class="nav-links">
            <a href="/home">Home</a>
            <a href="/hotel">Hotel</a>
            <a href="/attractions">Attractions</a>
            <a href="/trip-planner">Trip Planner</a>
            
        </div>
    </div>

    <div class="profile-mini">
       @if(Auth::check())

    <div class="profile">
        <a href="/profile">
            <img src="{{ asset('assets/img/pfp.jpg') }}">
        </a>
    </div>

@else

    <div class="profile">
        <a href="{{ route('login') }}">
            <img src="{{ asset('assets/img/pfp.jpg') }}">
        </a>
    </div>

@endif
    </div>

</div>

<!-- PAGE -->
<div class="page">

    <!-- HERO -->
    <div class="profile-hero">

        <div class="profile-left">

            <img src="{{ asset('assets/img/pfp.jpg') }}">

            <div class="profile-info">

                <h1>{{ Auth::user()->name }}</h1>

                <p>
                    Passionate traveler exploring Kuala Lumpur with smart itineraries and premium experiences.
                </p>

                <div class="badges">
                    <div class="badge">✈️ 12 Trips Planned</div>
                    <div class="badge">🏨 Hotel Explorer</div>
                    <div class="badge">⭐ Premium Traveler</div>
                </div>

            </div>

        </div>

        <div class="hero-stats">

            <div class="stat-box">
                <h2>18</h2>
                <p>Visited Attractions</p>
            </div>

            <div class="stat-box">
                <h2>RM4.2K</h2>
                <p>Total Spending</p>
            </div>

            <div class="stat-box">
                <h2>94%</h2>
                <p>Trip Satisfaction</p>
            </div>

        </div>

    </div>

    <!-- GRID -->
    <div class="dashboard-grid">

        <!-- LEFT -->
        <div class="left-grid">

            <!-- UPCOMING TRIPS -->
            <div class="card">

                <div class="section-title">
                    <h2>Upcoming Trips</h2>
                    <span>Next Destinations</span>
                </div>

                <div class="trip-card">

                    <div class="trip-left">

                        <img src="{{ asset('assets/img/hotel1.jpg') }}">

                        <div class="trip-details">
                            <h3>The RuMa Hotel Kuala Lumpur</h3>
                            <p>📅 20 May 2026 - 23 May 2026</p>
                            <p>👥 2 Guests • KLCC Area</p>
                        </div>

                    </div>

                    <div class="trip-badge">
                        Upcoming
                    </div>

                </div>

                <div class="trip-card">

                    <div class="trip-left">

                        <img src="{{ asset('assets/img/aquaria.jpg') }}">

                        <div class="trip-details">
                            <h3>Aquaria KLCC Exploration</h3>
                            <p>📅 21 May 2026</p>
                            <p>🐠 Family Attraction Experience</p>
                        </div>

                    </div>

                    <div class="trip-badge">
                        Booked
                    </div>

                </div>

            </div>

            <div class="history-section">

    <div class="history-section">
</div>

</div>

            <!-- RECENT INSIGHTS -->
            <div class="card">

                <div class="section-title">
                    <h2>Recent Insights</h2>
                    <span>Travel Analytics</span>
                </div>

                <div class="insight-grid">

                    <div class="insight-box">
                        <i class="fa-solid fa-hotel"></i>
                        <h3>8</h3>
                        <p>Hotels Compared</p>
                    </div>

                    <div class="insight-box">
                        <i class="fa-solid fa-location-dot"></i>
                        <h3>14</h3>
                        <p>Attractions Explored</p>
                    </div>

                    <div class="insight-box">
                        <i class="fa-solid fa-route"></i>
                        <h3>5</h3>
                        <p>Itineraries Created</p>
                    </div>

                </div>

            </div>

        </div>

        <!-- RIGHT -->
        <div class="right-grid">

            <!-- FAVORITE HOTEL -->
            <div class="card">

                <div class="section-title">
                    <h2>Favorite Hotels</h2>
                </div>

                <div class="favorite-item">
                    <img src="{{ asset('assets/img/hotel1.jpg') }}">

                    <div class="favorite-details">
                        <h4>The RuMa Hotel</h4>
                        <p>Luxury KLCC Experience</p>
                        <div class="stars">★★★★★</div>
                    </div>
                </div>

                <div class="favorite-item">
                    <img src="{{ asset('assets/img/hotel2.jpg') }}">

                    <div class="favorite-details">
                        <h4>Hilton KL</h4>
                        <p>Premium Business Stay</p>
                        <div class="stars">★★★★★</div>
                    </div>
                </div>

            </div>

            <!-- FAVORITE ATTRACTIONS -->
            <div class="card">

                <div class="section-title">
                    <h2>Favorite Attractions</h2>
                </div>

                <div class="favorite-item">
                    <img src="{{ asset('assets/img/aquaria.jpg') }}">

                    <div class="favorite-details">
                        <h4>Aquaria KLCC</h4>
                        <p>Interactive Ocean Journey</p>
                        <div class="stars">★★★★★</div>
                    </div>
                </div>

                <div class="favorite-item">
                    <img src="{{ asset('assets/img/klcc.jpg') }}">

                    <div class="favorite-details">
                        <h4>KLCC Twin Towers</h4>
                        <p>Iconic Skyline Landmark</p>
                        <div class="stars">★★★★★</div>
                    </div>
                </div>

            </div>

            <!-- SPENDING -->
            <div class="spending-box">

                <p>Total Travel Spending</p>

                <h2>RM 4,250</h2>

                <div class="progress-area">

                    <div class="progress-item">

                        <div class="progress-top">
                            <span>Hotels</span>
                            <span>65%</span>
                        </div>

                        <div class="progress-bar">
                            <div class="progress-fill" style="width:65%"></div>
                        </div>

                    </div>

                    <div class="progress-item">

                        <div class="progress-top">
                            <span>Attractions</span>
                            <span>25%</span>
                        </div>

                        <div class="progress-bar">
                            <div class="progress-fill" style="width:25%"></div>
                        </div>

                    </div>

                    <div class="progress-item">

                        <div class="progress-top">
                            <span>Transport</span>
                            <span>10%</span>
                        </div>

                        <div class="progress-bar">
                            <div class="progress-fill" style="width:10%"></div>
                        </div>

                    </div>

                </div>

            </div>

            <!-- ACCOUNT ACTION -->
<div class="card">

    <div class="section-title">

        <h2>Account</h2>

    </div>

    <form method="POST" action="{{ route('logout') }}">

        @csrf

        <button type="submit" class="logout-top-btn">

            <i class="fa-solid fa-right-from-bracket"></i>

            Logout Account

        </button>

    </form>

</div>

            </div>

        </div>

    </div>

</div>
<!-- FOOTER -->
<footer class="footer">

    <h3>Destinalytics</h3>

    <p>
        © 2026 Destinalytics. All Rights Reserved.
    </p>

    <p>
        Hotel and attraction information, pricing, and booking services
        may be provided through third-party platforms.
    </p>

    <p>
        Special thanks and credits to:
    </p>

    <div class="footer-logos">

        <a href="https://www.booking.com" target="_blank">
            Booking.com
        </a>

        <a href="https://www.agoda.com" target="_blank">
            Agoda
        </a>

        <a href="https://www.trip.com" target="_blank">
            Trip.com
        </a>

        <a href="https://www.klook.com" target="_blank">
            Klook
        </a>

    </div>

    <p style="margin-top:15px;font-size:12px;color:#999;">
        Disclaimer: Destinalytics is an academic Final Year Project.
        Booking services are handled by their respective providers.
    </p>

</footer>
</body>
</html>
