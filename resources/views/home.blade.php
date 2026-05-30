<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Destinalytics</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- CSS -->
    <link href="{{ asset('assets/css/theme.css') }}" rel="stylesheet">

    <style>

        body {
            background-color: #f4f1ec;
            font-family: 'Poppins', sans-serif;
            margin: 0;
        }

        /* NAVBAR */
        .navbar-custom {
            background-color: #e8e3dc;
            padding: 15px 30px;
            display: flex;
            align-items: center;
            position: relative;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 700;
            font-size: 20px;
            color: #000000;
        }

        .nav-center {
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
        }

        .nav-links a {
            margin: 0 15px;
            text-decoration: none;
            color: #000000;
            font-weight: 600;
            font-size: 15px;
        }

        .nav-links a.active {
            color: orange;
        }

        .profile {
            margin-left: auto;
        }

        .profile img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            cursor: pointer;
        }

        /* HERO */
        .hero {
            margin: 20px;
            border-radius: 25px;
            overflow: hidden;
            position: relative;
        }

        .hero img {
            width: 100%;
            height: 500px;
            object-fit: cover;
        }

        .hero-overlay {
            position: absolute;
            top: 0;
            left: 0;
            height: 100%;
            width: 40%;
            background: rgba(0,0,0,0.6);
            color: white;
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .hero-overlay h1 {
            font-size: 42px;
            font-weight: bold;
            line-height: 1.2;
            font-style: 'Geneva', serif;
        }

        .hero-overlay span {
            color: orange;
        }

        .hero-overlay p {
            margin-top: 10px;
            line-height: 1.6;
        }

        .hero-overlay button {
            margin-top: 20px;
            background: orange;
            border: none;
            padding: 12px 24px;
            border-radius: 30px;
            color: white;
            cursor: pointer;
            font-weight: 600;
            transition: 0.3s;
        }

        .hero-overlay button:hover {
            transform: translateY(-3px);
        }

        /* DASHBOARD */
        .dashboard {
            margin: 20px;
            padding: 25px;
            border-radius: 25px;
            background: #ddd7cf;
        }

        .dashboard iframe {
            border-radius: 18px;
        }

        /* PROMOTION SECTION */
        .promo-section{
            margin: 20px;
            background: linear-gradient(145deg,#dfd9ce);
            border-radius: 30px;
            overflow: hidden;

            display: grid;
            grid-template-columns: 1fr 1fr;

            align-items: center;

            color: white;
        }

        .promo-left{
            padding: 50px;
        }

        .promo-badge{
            display: inline-block;
            background: orange;
            color: white;

            padding: 8px 16px;

            border-radius: 30px;

            font-size: 13px;
            font-weight: 600;

            margin-bottom: 20px;
        }

        .promo-left h2{
            font-size: 42px;
            color : black;
            line-height: 1.2;
            margin-bottom: 20px;
        }

        .promo-left p{
            color: black;
            line-height: 1.7;
        }

        .promo-left button{
            margin-top: 25px;

            background: orange;
            border: none;

            padding: 14px 28px;

            border-radius: 30px;

            color: white;
            font-weight: 600;

            cursor: pointer;

            transition: 0.3s;
        }

        .promo-left button:hover{
            transform: translateY(-3px);
        }

        .promo-right img{
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* OFFERS SECTION */
        .offers-section{
            margin: 40px 20px;
        }

        .section-title{
            margin-bottom: 25px;
        }

        .section-title h2{
            margin: 0;
            font-size: 34px;
        }

        .section-title p{
            color: #666;
            margin-top: 5px;
        }

        .offers-grid{
            display: grid;
            grid-template-columns: repeat(3,1fr);
            gap: 25px;
        }

        /* OFFER CARD */
        .offer-card{
            background: #666

            border-radius: 25px;

            overflow: hidden;

            box-shadow:
            0 10px 30px rgba(0,0,0,0.08);

            transition: 0.3s;
        }

        .offer-card:hover{
            transform: translateY(-8px);
        }

        .offer-image{
            position: relative;
        }

        .offer-image img{
            width: 100%;
            height: 220px;
            object-fit: cover;
        }

        .offer-tag{
            position: absolute;
            top: 15px;
            left: 15px;

            background: #ef4444;
            color: white;

            padding: 8px 14px;

            border-radius: 20px;

            font-size: 12px;
            font-weight: 600;
        }

        .offer-tag.green{
            background: #10b981;
        }

        .offer-tag.blue{
            background: #3b82f6;
        }

        .offer-content{
            padding: 25px;
        }

        .offer-content h3{
            margin-top: 0;
            margin-bottom: 10px;
        }

        .offer-content p{
            color: #666;
            line-height: 1.6;
        }

        .offer-bottom{
            margin-top: 20px;

            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .old-price{
            text-decoration: line-through;
            color: #999;
            margin-right: 8px;
        }

        .new-price{
            color: orange;
            font-size: 22px;
            font-weight: 700;
        }

        .offer-bottom button{
            background: #111827;
            color: #999;

            border: none;

            padding: 10px 18px;

            border-radius: 15px;

            cursor: pointer;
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
        <img src="{{ asset('assets/img/icons/Logo.png') }}" width="40">
        Destinalytics
    </div>

    <div class="nav-center">
        <div class="nav-links">
            <a href="/home" class="active">Home</a>
            <a href="/hotel">Hotel</a>
            <a href="/attractions">Attractions</a>
            <a href="/trip-planner">Trip Planner</a>
        </div>
    </div>

    <div class="profile">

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


<!-- HERO SECTION -->
<div class="hero">

    <img src="{{ asset('assets/img/kuala_lumpur.jpg') }}" alt="Kuala Lumpur">

    <div class="hero-overlay">

        <h1>
            <span> Explore <br>
            Kuala Lumpur <br>
            with us </span>
        </h1>

        <p>
            Discover possibilities of travelling!
        </p>

        <button>
            Explore
        </button>

    </div>

</div>


<!-- DASHBOARD -->
<div class="dashboard">

    <iframe 
         src="https://app.powerbi.com/view?r=eyJrIjoiZTJiYmRlZGYtNjMyZi00MTYwLWI3MjUtZWFmNGY2ZmY3NDdiIiwidCI6IjE4Y2U3NmY2LTk5ZjQtNDU3Zi05ZjYyLWFjZDY1ZDliOTc3NyIsImMiOjEwfQ%3D%3D"  
        width="100%" 
        height="1250px"
        allowFullScreen="true"
        frameborder="0"
        style="border:none;">
    </iframe>

</div>


<!-- PROMOTION SECTION -->
<div class="promo-section">

    <div class="promo-left">

        <div class="promo-badge">
            Limited Time Offer
        </div>

        <h2>
            <span> Experience Luxury <br>
            in Kuala Lumpur </span>
        </h2>

        <p>
            Discover exclusive hotel stays, premium attractions,
            and unforgettable city experiences with Destinalytics.
        </p>

        <button>
            Explore Deals
        </button>

    </div>

    <div class="promo-right">

        <img src="{{ asset('assets/img/luxury.jpg') }}">

    </div>

</div>


<!-- BEST OFFERS -->
<div class="offers-section">

    <div class="section-title">
        <h2>Best Offers This Week</h2>
        <p>Trending destinations chosen for you</p>
    </div>

    <div class="offers-grid">

        <!-- CARD 1 -->
        <div class="offer-card">

            <div class="offer-image">

                <img src="{{ asset('assets/img/hotel1.jpg') }}">

                <div class="offer-tag">
                    25% OFF
                </div>

            </div>

            <div class="offer-content">

                <h3>The RuMa Hotel</h3>

                <p>
                    Luxury stay in the heart of Kuala Lumpur
                    with premium city views.
                </p>

                <div class="offer-bottom">

                    <div>
                        <span class="old-price">RM 480</span>
                        <span class="new-price">RM 350</span>
                    </div>

                    <button>
                        <a href="/ruma" class="active">View</a>
                    </button>

                </div>

            </div>

        </div>


        <!-- CARD 2 -->
        <div class="offer-card">

            <div class="offer-image">

                <img src="{{ asset('assets/img/aquaria.jpg') }}">

                <div class="offer-tag green">
                    Popular
                </div>

            </div>

            <div class="offer-content">

                <h3>Aquaria KLCC</h3>

                <p>
                    Explore the underwater world beneath
                    Kuala Lumpur city centre.
                </p>

                <div class="offer-bottom">

                    <div>
                        <span class="old-price">RM 95</span>
                        <span class="new-price">RM 75</span>
                    </div>

                    <button>
                        <a href="/aquaria" class="active">View</a>
                    </button>

                </div>

            </div>

        </div>


        <!-- CARD 3 -->
        <div class="offer-card">

            <div class="offer-image">

                <img src="{{ asset('assets/img/klcc.jpg') }}">

                <div class="offer-tag blue">
                    Trending
                </div>

            </div>

            <div class="offer-content">

                <h3>KLCC Twin Towers</h3>

                <p>
                    Visit Malaysia’s iconic skyline attraction
                    and skybridge experience.
                </p>

                <div class="offer-bottom">

                    <div>
                        <span class="old-price">RM 120</span>
                        <span class="new-price">RM 80</span>
                    </div>

                    <button>
                        <a href="/tower" class="active">View</a>
                    </button>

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


