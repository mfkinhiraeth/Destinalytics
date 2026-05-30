<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>The RuMa Hotel Kuala Lumpur</title>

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
    height:340px;
    background:
    linear-gradient(rgba(0,0,0,0.35),
    rgba(0,0,0,0.5)),
    url('{{ asset("assets/img/hotel3.jpg") }}')
    center/cover;

    display:flex;
    align-items:flex-end;
    padding:45px;
    color:white;
    border-radius:0 0 35px 35px;
}

.hero h1{
    font-size:42px;
    margin:0;
}

.hero p{
    font-size:16px;
    margin-top:10px;
}

/* CONTAINER */
.container{
    padding:35px;
}

/* GRID */
.top-section{
    display:grid;
    grid-template-columns:2fr 1fr;
    gap:25px;
}

.gallery img{
    width:100%;
    height:750px;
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

.facilities{
    background:white;
    padding:25px;
    border-radius:28px;
    box-shadow:0 8px 25px rgba(0,0,0,0.05);
}

.facilities span{
    display:inline-block;
    margin:8px;
    padding:12px 18px;
    background:#f4f1ec;
    border-radius:14px;
    font-weight:500;
    transition:0.3s;
}

.facilities span:hover{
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

/* BOOKING */
.booking-section{
    margin-top:30px;
    background:white;
    border-radius:28px;
    padding:30px;
    box-shadow:0 8px 25px rgba(0,0,0,0.05);
}

.booking-header{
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

.guest-box{
    margin-bottom:25px;
}

.guest-box input{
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

/* REVIEW */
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
        font-size:30px;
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
            <a href="/hotel" class="active">Hotel</a>
            <a href="/attractions">Attractions</a>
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
        <h1>The RuMa Hotel Kuala Lumpur</h1>
        <p>Luxury urban sanctuary in the heart of KLCC</p>
    </div>

</div>

<div class="container">

<!-- TOP -->
<div class="top-section">

    <div class="gallery">
        <img src="{{ asset('assets/img/hotel4.jpg') }}">
    </div>

    <div>

        <div class="map">

            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d4725.551006722105!2d101.71188467567607!3d3.1527533531290506!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31cc37d316606421%3A0x8fb2463f33d6fcca!2sThe%20Ruma%20Hotel%20and%20Residences!5e1!3m2!1sen!2smy!4v1778993135026!5m2!1sen!2smy" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>

            <div class="rating">
                ⭐⭐⭐⭐⭐ 4.8
            </div>

            <div class="quick-info">

                <div>📍 KLCC</div>

                <div>🏨 Luxury Boutique Hotel</div>

                <div>🏊 Infinity Pool</div>

                <div>🍽 Fine Dining</div>

            </div>

            <!-- BOOKING LINKS -->
<div class="booking-links">

    <a href="https://www.booking.com/hotel/my/the-ruma-and-residences.en-gb.html?aid=2440493&label=gem131js-10CAsooQFCF3RoZS1ydW1hLWFuZC1yZXNpZGVuY2VzSDNYA2ihAYgBAZgBM7gBF8gBDNgBA-gBAfgBAYgCAagCAbgC0rOn0AbAAgHSAiQ5YTQyYjBmYS0wZDk3LTRjNmEtODM1NC0zN2ZiMWM5OTQ3YmLYAgHgAgE&sid=02cd8951fa35cbe2c4fee4786c6d2b62&dest_id=-2403010&dest_type=city&dist=0&group_adults=4&group_children=0&hapos=1&hpos=1&no_rooms=1&req_adults=4&req_children=0&room1=A%2CA%2CA%2CA&sb_price_type=total&sr_order=popularity&srepoch=1779030507&srpvid=ccdd6a6a3574009b&type=total&ucfs=1&" target="_blank" class="booking-btn booking">
        <img src="{{ asset('assets/img/booking.webp') }}">
        Booking.com
    </a>

    <a href="https://www.agoda.com/the-ruma-hotel-and-residences/hotel/kuala-lumpur-my.html?ds=haqB9uvc%2BClST9Hd" target="_blank" class="booking-btn agoda">
        <img src="{{ asset('assets/img/agoda.png') }}">
        Agoda
    </a>

    <a href="https://www.trip.com/hotels/kuala-lumpur-hotel-detail-23817066/the-ruma-hotel-and-residences/" target="_blank" class="booking-btn trip">
        <img src="{{ asset('assets/img/trip.png') }}">
        Trip.com
    </a>

    <a href="https://www.klook.com/en-MY/hotels/detail/471826-the-ruma-hotel-and-residences/" target="_blank" class="booking-btn klook">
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
        The RuMa Hotel Kuala Lumpur is a luxury boutique hotel offering refined elegance,
        cultural charm, and world-class hospitality in the heart of the city.
    </p>

    <p>
        Blending modern luxury with Malaysian heritage, it provides an intimate
        and premium stay experience just minutes from KLCC.
    </p>

</div>

<!-- MID -->
<div class="mid-section">

    <div class="facilities">

        <h3>Facilities</h3>

        <span>🏊 Infinity Pool</span>
        <span>💪 Gym</span>
        <span>📶 Free WiFi</span>
        <span>🍽 Restaurant</span>
        <span>🍸 Bar</span>
        <span>🧖 Spa</span>
        <span>🚘 Valet Parking</span>
        <span>🛏 Luxury Rooms</span>

    </div>

    <div class="video-box">

        <iframe
            src="https://www.youtube.com/embed/YkG-3ylbNDA?si=EZWmH3ZV-786XWn3"
            frameborder="0"
            allowfullscreen>
        </iframe>

    </div>

</div>

<!-- BOOKING -->
<div class="booking-section">

    <div class="booking-header">

        <h2>Room Availability</h2>

        <div class="price-tag">
            From RM 480/night
        </div>

    </div>

    <div class="guest-box">

        <label><strong>Guests</strong></label>

        <input type="number" id="guests" value="1" min="1">

    </div>

    <div class="calendar">

        <h3>January 2026</h3>

        <div class="days" id="calendarDays"></div>

    </div>

</div>

<!-- REVIEWS -->
<div class="review-box">

    <h2>Guest Reviews</h2>

    <div class="review">
        “One of the most luxurious hotels in KL.”
    </div>

    <div class="review">
        “Perfect blend of heritage and modern design.”
    </div>

    <div class="review">
        “Excellent service and peaceful atmosphere.”
    </div>

</div>

</div>

<script>

const basePrices = [480,500,520,550,600,580,530];

function generateCalendar(){

    let html = "";

    let guests =
    document.getElementById("guests").value;

    for(let i=1;i<=31;i++){

        let price =
        basePrices[i%7] * guests;

        html += `

        <div class="day">

            <strong>${i}</strong>

            <br><br>

            RM ${price}

        </div>

        `;
    }

    document.getElementById("calendarDays")
    .innerHTML = html;
}

document.getElementById("guests")
.addEventListener("change", generateCalendar);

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