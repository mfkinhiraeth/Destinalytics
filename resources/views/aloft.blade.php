<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Aloft Kuala Lumpur Sentral</title>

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
    linear-gradient(rgba(0,0,0,0.3),
    rgba(0,0,0,0.45)),
    url('{{ asset("assets/img/hotel1.jpg") }}')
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
        <h1>Aloft Kuala Lumpur Sentral</h1>
        <p>Trendy lifestyle hotel beside KL Sentral</p>
    </div>

</div>

<div class="container">

<!-- TOP -->
<div class="top-section">

    <div class="gallery">
        <img src="{{ asset('assets/img/hotel2.jpg') }}">
    </div>

    <div>

        <div class="map">

            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d4725.641579422305!2d101.6863487!3d3.1327529!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31cc49c0399b7711%3A0x7d7630ef854f66de!2sAloft%20by%20Marriott%20Kuala%20Lumpur%20Sentral!5e1!3m2!1sen!2smy!4v1778989093087!5m2!1sen!2smy" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>

            <div class="rating">
                ⭐⭐⭐⭐ 4.6
            </div>

            <div class="quick-info">

                <div>📍 KL Sentral</div>

                <div>🎵 Trendy Lifestyle Hotel</div>

                <div>🏊 Rooftop Pool</div>

                <div>🍸 Live Music Lounge</div>

            </div>

            <!-- BOOKING LINKS -->
<div class="booking-links">

    <a href="https://www.booking.com/hotel/my/aloft-kuala-lumpur-sentral.en-gb.html?aid=2440493&label=gem131js-10CAsooQFCGmFsb2Z0LWt1YWxhLWx1bXB1ci1zZW50cmFsSDNYA2ihAYgBAZgBM7gBF8gBDNgBA-gBAfgBAYgCAagCAbgCrrin0AbAAgHSAiRhN2QzNDc1ZS1lNDBjLTQ4NDItYjM5ZS01YTk4YjFiNGYwYmXYAgHgAgE&sid=02cd8951fa35cbe2c4fee4786c6d2b62&dest_id=-2403010&dest_type=city&dist=0&group_adults=4&group_children=0&hapos=1&hpos=1&no_rooms=1&req_adults=4&req_children=0&room1=A%2CA%2CA%2CA&sb_price_type=total&sr_order=popularity&srepoch=1779031215&srpvid=41c46b983b5c018d&type=total&ucfs=1&" target="_blank" class="booking-btn booking">
        <img src="{{ asset('assets/img/booking.webp') }}">
        Booking.com
    </a>

    <a href="https://www.agoda.com/aloft-kuala-lumpur-sentral_14/hotel/kuala-lumpur-my.html?cid=1844104&ds=XoMCTT4hkbCQCP%2Fz" target="_blank" class="booking-btn agoda">
        <img src="{{ asset('assets/img/agoda.png') }}">
        Agoda
    </a>

    <a href="https://my.trip.com/hotels/list/searchresults?city=315&hotelid=992942&locale=en_my&curr=myr&allianceid=14900&sid=4141434&ppcid=ckid-1715760644_adid-596457806784_akid-kwd-353035312967_adgid-138069438444&utm_source=google&utm_medium=cpc&utm_campaign=17164765429&gad_source=1&gad_campaignid=17164765429&gbraid=0AAAAABn2eFK1OjHz1fpolyLkR1FhG9lf6&gclid=Cj0KCQjwzqXQBhD2ARIsAKrIeU9DzyQUAWUwSUoZ38xcVcgt0hNTPvPWoidCKOVzJtbhVDftrwj3zFkaAoFWEALw_wcB" target="_blank" class="booking-btn trip">
        <img src="{{ asset('assets/img/trip.png') }}">
        Trip.com
    </a>

    <a href="https://www.klook.com/en-MY/hotels/detail/391714-aloft-kuala-lumpur-sentral/?check_in=2026-05-27&check_out=2026-05-28&room_num=1&adult_num=2&child_num=0&age=&page_source=hotel_list_page&is_suggest_time=1&source_price_token=eyJjdXJyZW5jeSI6Ik1ZUiIsImhvdGVsSWQiOjM5MTcxNCwibGlzdGluZ1BhZ2VOb0RhdGVTZWFyY2giOi0xLCJwcmljZSI6MzU5LjQxLCJzb3VyY2UiOjF9&serverData=c4b4633956ecd40b41d0acc24aaa477a57469f8b4f4961c8909c907e53d4b97733bfd2fcae0ab0cd4111956a2e3176430187e1c29fac54b36daa201927a7a0c6deaac3ec3ce9e9a724ca7b2004a627c7c40dfd9c44da728ef31f43dd57fe7804&price_select=taxes%7C1" target="_blank" class="booking-btn klook">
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
        Aloft Kuala Lumpur Sentral combines modern design, vibrant social spaces,
        and stylish comfort for travelers seeking an energetic city stay experience.
    </p>

    <p>
        Located beside KL Sentral transportation hub, guests enjoy excellent
        accessibility, nightlife experiences, rooftop leisure facilities,
        and trendy urban hospitality.
    </p>

</div>

<!-- MID -->
<div class="mid-section">

    <div class="facilities">

        <h3>Facilities</h3>

        <span>🏊 Rooftop Pool</span>
        <span>🎵 Live Music</span>
        <span>💪 Fitness Centre</span>
        <span>📶 Free WiFi</span>
        <span>🍸 Lounge Bar</span>
        <span>☕ Café</span>
        <span>🚘 Parking</span>
        <span>🛏 Modern Rooms</span>

    </div>

    <div class="video-box">

        <iframe
            src="https://www.youtube.com/embed/K6TFsATvtiU?si=bU-BntIonrxHcUpu"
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
            From RM 280/night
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
        “Great atmosphere and amazing rooftop pool.”
    </div>

    <div class="review">
        “Perfect location beside KL Sentral station.”
    </div>

    <div class="review">
        “Modern rooms and fun social environment.”
    </div>

</div>

</div>

<script>

const basePrices = [280,300,330,350,390,420,310];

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