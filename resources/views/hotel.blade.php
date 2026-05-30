
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Hotel Page</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
body {
    font-family: 'Poppins', sans-serif;
    background: #f4f1ec;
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
}

.nav-center {
    position: absolute;
    left: 50%;
    transform: translateX(-50%);
}

.nav-links a {
    margin: 0 15px;
    text-decoration: none;
    color: #333;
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
    border-radius: 20px;
    overflow: hidden;
    position: relative;
}

.hero img {
    width: 100%;
    height: 300px;
    object-fit: cover;
}

.hero-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 30%;
    height: 100%;
    background: rgba(255,140,0,0.7);
    padding: 30px;
    color: black;
}

/* =========================
   SEARCH BAR - GLASS STYLE
========================= */

.search-box{
    margin: 35px auto 20px;
    width: 90%;
    display: flex;
    justify-content: center;
}

.search-box input{
    width: 100%;
    max-width: 750px;
    padding: 18px 28px;
    border-radius: 25px;
    border: 1px solid rgba(255,255,255,0.3);
    background: rgba(255,255,255,0.6);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);

    font-size: 15px;
    font-family: 'Poppins', sans-serif;
    color: #333;

    box-shadow:
    0 8px 32px rgba(31,38,135,0.08);

    transition: all 0.35s ease;
    outline: none;
}

.search-box input:focus{
    transform: scale(1.02);
    background: rgba(255,255,255,0.9);

    box-shadow:
    0 12px 35px rgba(255,165,0,0.18);

    border: 1px solid rgba(255,165,0,0.4);
}

.search-box input::placeholder{
    color: #777;
    font-weight: 500;
}

/* =========================
   FILTER BUTTONS
========================= */

.filters{
    display:flex;
    justify-content:center;
    flex-wrap:wrap;
    gap:18px;
    margin:25px 20px 35px;
}

.filters select{

    padding:14px 24px;
    border:none;
    border-radius:18px;

    background: linear-gradient(
        145deg,
        #ffffff,
        #f1ebe3
    );

    font-family:'Poppins',sans-serif;
    font-size:14px;
    font-weight:600;

    color:#444;

    box-shadow:
    6px 6px 14px rgba(0,0,0,0.06),
    -6px -6px 14px rgba(255,255,255,0.8);

    cursor:pointer;
    transition:0.3s ease;
    outline:none;
}

/* HOVER */
.filters select:hover{

    transform:
    translateY(-4px);

    background:
    linear-gradient(
        145deg,
        #fff8ef,
        #fbe7cc
    );

    box-shadow:
    0 12px 22px rgba(255,165,0,0.18);
}

/* CLICK */
.filters select:focus{

    border:2px solid orange;

    background:white;
}

/* MOBILE */
@media(max-width:768px){

    .filters{
        flex-direction:column;
        align-items:center;
    }

    .filters select{
        width:100%;
        max-width:320px;
    }
}

/* HOTEL GRID */
.hotel-list {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
    margin: 20px;
}

.hotel-card {
    background: white;
    border-radius: 15px;
    overflow: hidden;
    cursor: pointer;
    transition: 0.2s;
}

.hotel-card:hover {
    transform: scale(1.03);
}

.hotel-card img {
    width: 100%;
    height: 150px;
    object-fit: cover;
}

.hotel-info {
    padding: 10px;
}

.price {
    color: orange;
    font-weight: bold;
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
            <a href="/">Home</a>
            <a href="/hotel" class="active">Hotel</a>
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

<!-- HERO -->
<div class="hero">
    <img src="{{ asset('assets/img/hotel_banner.jpg') }}">
    <div class="hero-overlay">
        <h1>Hotel Getaway</h1>
        <p>Discover possibilities of travelling!</p>
    </div>
</div>

<!-- SEARCH -->
<div class="search-box">
    <input type="text" id="searchInput" placeholder="Search Hotel...">
</div>

<!-- FILTER -->
<div class="filters">
    
    <select id="priceFilter">
        <option value="">Price</option>
        <option value="100">Below RM100</option>
        <option value="200">Below RM200</option>
        <option value="400">Below RM400</option>
    </select>
</div>

<!-- HOTEL LIST -->
<div class="hotel-list" id="hotelList"></div>

<script>
const hotels = [
    {name:"The RuMa Hotel", price:350, location:"KL", img:"hotel13.jpg"},
    {name:"Hilton Hotel KL", price:135, location:"KL", img:"hotel5.jpg"},
    {name:"Element KL", price:120, location:"KL", img:"hotel3.jpg"},
    {name:"St Regis KL", price:300, location:"KL", img:"hotel11.jpg"},
    {name:"Quill Residences", price:250, location:"KL", img:"hotel9.jpg"},
    {name:"Aloft Hotel KL", price:220, location:"KL", img:"hotel1.jpg"},
    {name:"Hyatt Centric KL", price:340, location:"KL", img:"hotel7.jpg"},
    {name:"Star Suites KLCC", price:400, location:"KL", img:"hotel15.jpg"},
];

function displayHotels(data){
    let html = "";
    data.forEach(hotel => {
        html += `
        <div class="hotel-card" onclick="goToHotel('${hotel.name}')">
            <img src="/assets/img/${hotel.img}">
            <div class="hotel-info">
                <h4>${hotel.name}</h4>
                <p>Kuala Lumpur</p>
                <p class="price">RM ${hotel.price}</p>
            </div>
        </div>`;
    });
    document.getElementById("hotelList").innerHTML = html;
}

displayHotels(hotels);

/* NAVIGATION FUNCTION */
function goToHotel(name){
    if(name === "The RuMa Hotel"){
        window.location = "/ruma";
    }
    if(name === "Hilton Hotel KL"){
        window.location = "/hilton";
    }
    if(name === "Element KL"){
        window.location = "/element";
    }
    if(name === "St Regis KL"){
        window.location = "/regis";
    }
    if(name === "Quill Residences"){
        window.location = "/quill";
    }
    if(name === "Aloft Hotel KL"){
        window.location = "/aloft";
    }
    if(name === "Hyatt Centric KL"){
        window.location = "/hyatt";
    }
    if(name === "Star Suites KLCC"){
        window.location = "/star";
    }
}

/* SEARCH + FILTER */
document.getElementById("searchInput").addEventListener("keyup", filterHotels);
document.getElementById("priceFilter").addEventListener("change", filterHotels);

function filterHotels(){
    let search = document.getElementById("searchInput").value.toLowerCase();
    let price = document.getElementById("priceFilter").value;

    let filtered = hotels.filter(hotel => {
        return hotel.name.toLowerCase().includes(search) &&
        (price === "" || hotel.price <= price);
    });

    displayHotels(filtered);
}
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


