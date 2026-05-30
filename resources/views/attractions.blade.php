<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Attractions Page</title>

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
    background: rgba(0, 128, 0, 0.7);
    padding: 30px;
    color: white;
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

/* GRID */
.attraction-list {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
    margin: 20px;
}

.card {
    background: white;
    border-radius: 15px;
    overflow: hidden;
    cursor: pointer;
    transition: 0.3s;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.card img {
    width: 100%;
    height: 150px;
    object-fit: cover;
}

.card-info {
    padding: 10px;
}

.rating {
    color: green;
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
            <a href="/hotel">Hotel</a>
            <a href="/attractions" class="active">Attractions</a>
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
    <img src="{{ asset('assets/img/attraction_banner.jpg') }}">
    <div class="hero-overlay">
        <h1>Explore Attractions</h1>
        <p>Discover Kuala Lumpur’s best places!</p>
    </div>
</div>

<!-- SEARCH -->
<div class="search-box">
    <input type="text" id="searchInput" placeholder="Search Attractions...">
</div>

<!-- FILTER -->
<div class="filters">
    <select id="categoryFilter">
        <option value="">Category</option>
        <option value="Landmark">Landmark</option>
        <option value="Nature">Nature</option>
        <option value="Cultural">Cultural</option>
    </select>

    <select id="ratingFilter">
        <option value="">Rating</option>
        <option value="3">3+</option>
        <option value="4">4+</option>
        <option value="5">5</option>
    </select>
</div>

<!-- LIST -->
<div class="attraction-list" id="attractionList"></div>

<script>
const attractions = [
    {name:"KLCC Twin Towers", rating:5, category:"Landmark", img:"klcc.jpg", link:"/klcc"},
    {name:"Aquaria KLCC", rating:4, category:"Nature", img:"aquaria.jpg", link:"/aquaria"},
    {name:"Batu Caves", rating:5, category:"Nature", img:"batu.jpg", link:"/batu"},
    {name:"Central Market", rating:4, category:"Cultural", img:"pasarseni.jpg", link:"/pasarseni"},
    {name:"KL Bird Park", rating:4, category:"Nature", img:"birdpark.jpg", link:"/birdpark"},
    {name:"National Museum", rating:4, category:"Cultural", img:"museum.jpg", link:"/museum"},
    {name:"Menara KL Tower", rating:4, category:"Landmark", img:"tower.jpg", link:"/tower"},
    {name:"National Mosque", rating:4, category:"Cultural", img:"mosque.jpg", link:"/mosque"},
];

function displayAttractions(data){
    let html = "";
    data.forEach(item => {
        html += `
        <div class="card" onclick="window.location='${item.link}'">
            <img src="/assets/img/${item.img}">
            <div class="card-info">
                <h4>${item.name}</h4>
                <p>Kuala Lumpur</p>
                <p class="rating">⭐ ${item.rating}</p>
            </div>
        </div>`;
    });

    document.getElementById("attractionList").innerHTML = html;
}

displayAttractions(attractions);

/* FILTER LOGIC */
document.getElementById("searchInput").addEventListener("keyup", filterData);
document.getElementById("categoryFilter").addEventListener("change", filterData);
document.getElementById("ratingFilter").addEventListener("change", filterData);

function filterData(){
    let search = document.getElementById("searchInput").value.toLowerCase();
    let category = document.getElementById("categoryFilter").value;
    let rating = document.getElementById("ratingFilter").value;

    let filtered = attractions.filter(item => {
        return item.name.toLowerCase().includes(search) &&
        (category === "" || item.category === category) &&
        (rating === "" || item.rating >= rating);
    });

    displayAttractions(filtered);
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