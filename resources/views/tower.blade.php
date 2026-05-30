<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Menara Kuala Lumpur Tower</title>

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
    url('{{ asset("assets/img/tower.jpg") }}')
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

/* TICKET */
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
        <h1>Menara Kuala Lumpur Tower</h1>
        <p>Enjoy breathtaking panoramic views of Kuala Lumpur</p>
    </div>

</div>

<div class="container">

<!-- TOP -->
<div class="top-section">

    <div class="gallery">
        <img src="{{ asset('assets/img/tower2.jpg') }}">
    </div>

    <div>

        <div class="map">

            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d4725.553354116433!2d101.70134382497118!3d3.152236596823148!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31cc482b1dcd5813%3A0x106058ce3bc33aba!2sMenara%20Kuala%20Lumpur!5e1!3m2!1sen!2smy!4v1779076258214!5m2!1sen!2smy" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>

            <div class="rating">
                ⭐⭐⭐⭐⭐ 4.7
            </div>

            <div class="quick-info">

                <div>📍 Jalan Puncak, KL</div>

                <div>🌆 360° City View</div>

                <div>📸 Sky Deck Experience</div>

                <div>🍽 Revolving Restaurant</div>

            </div>
<!-- BOOKING LINKS -->
<div class="booking-links">

    <a href="https://www.booking.com/attractions/my/prselfvimyyz-kuala-lumpur-tower-admission-ticket-and-city-tour.en-gb.html?selected_currency=MYR&source=searchresults-pinned-product-card&aid=356980&label=gog235jc-10Egx0aGluZ3NfdG9fZG8oggJCD21lbmFyYS1rbC10b3dlckgzWANooQGIAQGYATO4ARfIAQzYAQPoAQH4AQGIAgGoAgG4At-K7NAGwAIB0gIkOWYxOTVlNjUtNTRmZC00NThmLWI5ZDUtYjMwMjQ4MDBhMTJk2AIB4AIB&ufi=-2403010&date=2026-05-31&timeslot=ATS-PRsELfVIMyYz-202605310930-nullnull&ticket_type=OFK454TNLJUK" target="_blank" class="booking-btn booking">
        <img src="{{ asset('assets/img/booking.webp') }}">
        Booking.com
    </a>

    <a href="https://www.agoda.com/activities/detail/my/kuala-lumpur/kuala-lumpur-city-tour-kl-tower-observation-deck-ticket-1486510?cid=1844104" target="_blank" class="booking-btn agoda">
        <img src="{{ asset('assets/img/agoda.png') }}">
        Agoda
    </a>

    <a href="https://www.trip.com/travel-guide/attraction/kuala-lumpur/kl-tower-76118/" target="_blank" class="booking-btn trip">
        <img src="{{ asset('assets/img/trip.png') }}">
        Trip.com
    </a>

    <a href="https://www.klook.com/en-MY/activity/2287-kl-tower-kuala-lumpur/" target="_blank" class="booking-btn klook">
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
        Menara Kuala Lumpur Tower is one of the tallest telecommunications towers in the world
        and among Kuala Lumpur’s most iconic attractions.
    </p>

    <p>
        Visitors can enjoy stunning skyline views from the observation deck,
        experience the thrilling Sky Box,
        dine at the revolving restaurant,
        and explore cultural and eco-tourism attractions nearby.
    </p>

</div>

<!-- MID -->
<div class="mid-section">

    <div class="highlights">

        <h3>Highlights</h3>

        <span>🌆 Observation Deck</span>
        <span>📸 Sky Box</span>
        <span>🍽 Atmosphere 360</span>
        <span>🌃 Night View</span>
        <span>🎡 Family Attraction</span>
        <span>📷 Photography Spot</span>
        <span>🏙 Kuala Lumpur Skyline</span>
        <span>🌿 Eco Forest Park</span>

    </div>

    <div class="video-box">

        <iframe
            src="https://www.youtube.com/embed/HdnR2qk0L5M?si=bNWMKGRBfcA0LMem"
            frameborder="0"
            allowfullscreen>
        </iframe>

    </div>

</div>

<!-- TICKET -->
<div class="ticket-section">

    <div class="ticket-header">

        <h2>Ticket Pricing</h2>

        <div class="price-tag">
            From RM 49/person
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
        “The skyline view during sunset is absolutely amazing.”
    </div>

    <div class="review">
        “Sky Box experience was thrilling and unforgettable.”
    </div>

    <div class="review">
        “One of the must-visit attractions in Kuala Lumpur.”
    </div>

</div>

</div>

<script>

const basePrices = [49,55,52,60,58,65,54];

function generateCalendar(){

    let html = "";

    let visitors =
    document.getElementById("visitors").value;

    for(let i=1;i<=31;i++){

        let price =
        basePrices[i%7] * visitors;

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

document.getElementById("visitors")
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