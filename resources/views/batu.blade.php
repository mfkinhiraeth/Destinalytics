<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Batu Caves</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>

body{
    font-family:'Poppins',sans-serif;
    background:#f4f1ec;
    margin:0;
}

/* NAVBAR */
.navbar-custom{
    background-color:#e8e3dc;
    padding:15px 30px;
    display:flex;
    align-items:center;
    position:relative;
}

.logo{
    display:flex;
    align-items:center;
    gap:10px;
    font-weight:700;
    font-size:20px;
}

.nav-center{
    position:absolute;
    left:50%;
    transform:translateX(-50%);
}

.nav-links a{
    margin:0 15px;
    text-decoration:none;
    color:#333;
    font-weight:600;
    font-size:15px;
}

.nav-links a.active{
    color:orange;
}

.profile{
    margin-left:auto;
}

.profile img{
    width:40px;
    height:40px;
    border-radius:50%;
    object-fit:cover;
    cursor:pointer;
}

/* HERO */
.hero{
    height:350px;
    background:
    linear-gradient(rgba(0,0,0,0.35),
    rgba(0,0,0,0.5)),
    url('{{ asset("assets/img/batu.jpg") }}')
    center/cover;

    display:flex;
    align-items:flex-end;
    padding:45px;
    color:white;
    border-radius:0 0 35px 35px;
}

.hero h1{
    font-size:45px;
    margin:0;
}

.hero p{
    margin-top:10px;
    font-size:16px;
}

/* CONTAINER */
.container{
    padding:35px;
}

/* TOP GRID */
.top-section{
    display:grid;
    grid-template-columns:2fr 1fr;
    gap:25px;
}

.gallery img{
    width:100%;
    height:625px;
    object-fit:cover;
    border-radius:28px;
    box-shadow:0 10px 30px rgba(0,0,0,0.08);
}

.map{
    background:white;
    padding:18px;
    border-radius:28px;
    box-shadow:0 8px 25px rgba(0,0,0,0.06);
}

.map iframe{
    width:100%;
    height:280px;
    border:none;
    border-radius:18px;
}

.rating{
    margin-top:15px;
    font-size:22px;
    font-weight:600;
}

.quick-info{
    margin-top:15px;
}

.quick-info div{
    background:#f7f4ef;
    padding:14px;
    border-radius:14px;
    margin-bottom:10px;
    font-size:14px;
    font-weight:500;
}

/* OVERVIEW */
.overview{
    margin-top:30px;
    background:white;
    padding:28px;
    border-radius:28px;
    box-shadow:0 8px 25px rgba(0,0,0,0.05);
    line-height:1.8;
}

/* MID */
.mid-section{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:25px;
    margin-top:30px;
}

.highlights{
    background:white;
    padding:25px;
    border-radius:28px;
    box-shadow:0 8px 25px rgba(0,0,0,0.05);
}

.highlights span{
    display:inline-block;
    margin:8px;
    padding:12px 18px;
    background:#f4f1ec;
    border-radius:14px;
    font-weight:500;
    transition:0.3s;
}

.highlights span:hover{
    background:orange;
    color:white;
    transform:translateY(-3px);
}

.video-box{
    height:340px;
    border-radius:28px;
    overflow:hidden;
    box-shadow:0 8px 25px rgba(0,0,0,0.05);
}

.video-box iframe{
    width:100%;
    height:100%;
}

/* VISIT */
.ticket-section{
    margin-top:30px;
    background:white;
    border-radius:28px;
    padding:30px;
    box-shadow:0 8px 25px rgba(0,0,0,0.05);
}

.ticket-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}

.price-tag{
    background:orange;
    color:white;
    padding:12px 22px;
    border-radius:16px;
    font-weight:600;
    font-size:18px;
}

.visitor-box{
    margin-bottom:25px;
}

.visitor-box input{
    width:120px;
    padding:12px;
    border-radius:12px;
    border:1px solid #ddd;
    margin-left:10px;
}

.calendar{
    background:#efe6db;
    padding:25px;
    border-radius:25px;
}

.days{
    display:grid;
    grid-template-columns:repeat(7,1fr);
    gap:12px;
    margin-top:20px;
}

.day{
    background:white;
    padding:18px 10px;
    text-align:center;
    border-radius:18px;
    transition:0.3s;
    cursor:pointer;
}

.day:hover{
    background:orange;
    color:white;
    transform:translateY(-5px);
}
/* BOOKING BUTTONS */
.booking-links{
    margin-top:20px;
    display:grid;
    grid-template-columns:repeat(2,1fr);
    gap:12px;
}

.booking-btn{
    display:flex;
    align-items:center;
    justify-content:center;
    gap:10px;
    padding:12px;
    border-radius:14px;
    font-weight:600;
    text-decoration:none;
    color:white;
    transition:0.3s;
    box-shadow:0 6px 15px rgba(0,0,0,0.1);
}

.booking-btn img{
    width:22px;
    height:22px;
}

/* Individual brand colors */
.booking{
    background:#003580; /* Booking.com blue */
}

.agoda{
    background:#5B2EFF; /* Agoda purple */
}

.trip{
    background:#1A8F3C; /* Trip.com green */
}

.klook{
    background:#FF5A00; /* Klook orange */
}

.booking-btn:hover{
    transform:translateY(-4px);
    opacity:0.9;
}
/* REVIEWS */
.review-box{
    margin-top:30px;
    background:white;
    padding:25px;
    border-radius:28px;
    box-shadow:0 8px 25px rgba(0,0,0,0.05);
}

.review{
    padding:18px;
    background:#f7f4ef;
    border-radius:18px;
    margin-top:15px;
}

/* RESPONSIVE */
@media(max-width:950px){

    .top-section,
    .mid-section{
        grid-template-columns:1fr;
    }

    .hero h1{
        font-size:32px;
    }

    .days{
        grid-template-columns:repeat(4,1fr);
    }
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
            <a href="/home">Home</a>
            <a href="/hotel">Hotel</a>
            <a href="/attractions" class="active">Attractions</a>
            <a href="/trip-planner">Trip Planner</a>
        </div>
    </div>

    <div class="profile">
        <img src="{{ asset('assets/img/pfp.jpg') }}">
    </div>

</div>

<!-- HERO -->
<div class="hero">

    <div>
        <h1>Batu Caves</h1>
        <p>Malaysia’s iconic Hindu temple and limestone cave attraction</p>
    </div>

</div>

<div class="container">

<!-- TOP -->
<div class="top-section">

    <div class="gallery">
        <img src="{{ asset('assets/img/batu2.jpg') }}">
    </div>

    <div>

        <div class="map">

            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d151216.84839696277!2d101.63059097789626!3d3.1581405023116353!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31cc470c8949a805%3A0xf2bfebb2b36f9ef9!2sBatu%20Caves!5e1!3m2!1sen!2smy!4v1779034443008!5m2!1sen!2smy" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>

            <div class="rating">
                ⭐⭐⭐⭐⭐ 4.7
            </div>

            <div class="quick-info">

                <div>📍 Gombak, Selangor</div>

                <div>🛕 Hindu Temple Site</div>

                <div>🌈 Colorful Rainbow Stairs</div>

                <div>🐒 Wild Monkeys Around Area</div>

            </div>
                <!-- BOOKING LINKS -->
<div class="booking-links">

    <a href="https://www.booking.com/attractions/my/pri7q6dsrklt-aquaria-klcc-e-ticket-with-one-way-transfer.en-gb.html?selected_currency=MYR&source=searchresults-product-card&aid=304142&label=gen173nr-10CAEoggI46AdIM1gEaKEBiAEBmAEzuAEXyAEM2AED6AEB-AEBiAIBqAIBuALB_-vQBsACAdICJDVmNTYyNzVmLTNkYWQtNGFiNC1hYjE5LThiOGI4NWY5MGJlYtgCAeACAQ&ufi=-2403010" target="_blank" class="booking-btn booking">
        <img src="{{ asset('assets/img/booking.webp') }}">
        Booking.com
    </a>

    <a href="https://www.agoda.com/activities/detail/my/kuala-lumpur/aquaria-klcc-direct-entry-ticket?cid=1844104" target="_blank" class="booking-btn agoda">
        <img src="{{ asset('assets/img/agoda.png') }}">
        Agoda
    </a>

    <a href="https://www.trip.com/travel-guide/attraction/kuala-lumpur/aquaria-klcc-13608310/" target="_blank" class="booking-btn trip">
        <img src="{{ asset('assets/img/trip.png') }}">
        Trip.com
    </a>

    <a href="https://www.klook.com/en-MY/activity/3792-aquaria-klcc-kuala-lumpur/" target="_blank" class="booking-btn klook">
        <img src="{{ asset('assets/img/klook.png') }}">
        Klook
    </a>

</div>
        </div>

    </div>

</div>

<!-- OVERVIEW -->
<div class="overview">

    <h2>Overview</h2>

    <p>
        Batu Caves is one of Malaysia’s most famous cultural and religious attractions,
        featuring giant limestone caves, colorful staircases, and Hindu temples.
    </p>

    <p>
        Visitors can climb the iconic rainbow staircase, explore cave temples,
        enjoy panoramic views, and experience the vibrant atmosphere especially
        during Thaipusam celebrations.
    </p>

</div>

<!-- MID -->
<div class="mid-section">

    <div class="highlights">

        <h3>Highlights</h3>

        <span>🛕 Cave Temples</span>
        <span>🌈 Rainbow Stairs</span>
        <span>🐒 Monkeys</span>
        <span>📸 Photography Spot</span>
        <span>⛰ Limestone Cave</span>
        <span>🙏 Religious Landmark</span>
        <span>🚆 KTM Access</span>
        <span>🎉 Thaipusam Festival</span>

    </div>

    <div class="video-box">

        <iframe
            src="https://www.youtube.com/embed/FUFJnVsDpiY?si=b8ycy8-KKDaSW1Mg"
            frameborder="0"
            allowfullscreen>
        </iframe>

    </div>

</div>

<!-- VISIT -->
<div class="ticket-section">

    <div class="ticket-header">

        <h2>Visit Information</h2>

        <div class="price-tag">
            FREE ENTRY
        </div>

    </div>

    <div class="visitor-box">

        <label><strong>Visitors</strong></label>

        <input type="number" id="visitors" value="1" min="1">

    </div>

    <div class="calendar">

        <h3>January 2026</h3>

        <div class="days" id="calendarDays"></div>

    </div>

</div>

<!-- REVIEWS -->
<div class="review-box">

    <h2>Visitor Reviews</h2>

    <div class="review">
        “The rainbow staircase is absolutely beautiful.”
    </div>

    <div class="review">
        “A unique cultural experience and must-visit attraction.”
    </div>

    <div class="review">
        “Amazing cave atmosphere and stunning temple architecture.”
    </div>

</div>

</div>

<script>

function generateCalendar(){

    let html = "";

    for(let i=1;i<=31;i++){

        html += `

        <div class="day">

            <strong>${i}</strong>

            <br><br>

            Open

        </div>

        `;
    }

    document.getElementById("calendarDays")
    .innerHTML = html;
}

generateCalendar();

</script>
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