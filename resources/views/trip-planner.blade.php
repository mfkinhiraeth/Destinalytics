@php

$isEdit = isset($trip);

@endphp

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Destinalytics Trip Planner</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:'Poppins',sans-serif;
    background:#f4f1ec;
    color:#222;
}

/* =========================================
   NAVBAR
========================================= */

.navbar-custom{
    background:#e8e3dc;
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
}

/* =========================================
   MAIN
========================================= */

.main{
    display:grid;
    grid-template-columns:1fr 350px;
    gap:25px;
    padding:30px;
}

/* =========================================
   LEFT PANEL
========================================= */

.left-panel{
    background:white;
    border-radius:30px;
    padding:25px;
    box-shadow:0 10px 30px rgba(0,0,0,0.06);
}

/* =========================================
   TOP BAR
========================================= */

.top-bar{
    display:flex;
    gap:15px;
    align-items:center;
    flex-wrap:wrap;
    margin-bottom:25px;
}

.input-box{
    background:#f7f4ef;
    padding:14px 18px;
    border-radius:18px;
    border:1px solid #eee;
}

.input-box label{
    display:block;
    font-size:12px;
    color:#777;
    margin-bottom:5px;
}

.input-box input{
    border:none;
    background:none;
    font-family:'Poppins';
    font-weight:600;
    font-size:15px;
}

.save-btn{
    background:orange;
    color:white;
    border:none;
    padding:15px 24px;
    border-radius:18px;
    cursor:pointer;
    font-weight:600;
    transition:0.3s;
}

.save-btn:hover{
    transform:translateY(-2px);
}

.add-btn{
    background:#222;
    color:white;
    border:none;
    padding:15px 24px;
    border-radius:18px;
    cursor:pointer;
    font-weight:600;
    transition:0.3s;
}

.add-btn:hover{
    transform:translateY(-2px);
}

/* =========================================
   PLANNER
========================================= */

.planner-wrapper{
    background:white;
    border-radius:30px;
    overflow:hidden;
    border:1px solid #eee;
    box-shadow:0 10px 30px rgba(0,0,0,0.06);
}

.time-header{
    display:grid;
    grid-template-columns:220px repeat(13,1fr);
    background:#f7f3ee;
    border-bottom:1px solid #eee;
}

.time-cell{
    padding:18px 10px;
    text-align:center;
    font-weight:600;
    font-size:14px;
    color:#666;
    border-left:1px solid #eee;
}

.time-empty{
    background:white;
}

.planner-body{
    display:flex;
    flex-direction:column;
}

.day-row{
    display:grid;
    grid-template-columns:220px repeat(13,1fr);
    min-height:150px;
    border-bottom:1px solid #eee;
}

.day-info{
    background:#faf7f2;
    padding:20px;
    display:flex;
    flex-direction:column;
    justify-content:center;
    border-right:1px solid #eee;
}

.day-name{
    font-size:22px;
    font-weight:700;
}

.day-date{
    margin-top:6px;
    color:#777;
}

.slot{
    border-left:1px solid #f0f0f0;
    position:relative;
    padding:8px;
    transition:0.2s;
}

.slot:hover{
    background:#fffaf4;
}

/* =========================================
   ACTIVITY CARD
========================================= */

.activity-card{
    position:relative;
    height:130px;
    border-radius:18px;
    overflow:hidden;
    box-shadow:0 8px 20px rgba(0,0,0,0.1);
}

.activity-card img{
    width:100%;
    height:100%;
    object-fit:cover;
    filter:brightness(0.75);
}

.activity-overlay{
    position:absolute;
    inset:0;
    padding:12px;
    display:flex;
    flex-direction:column;
    justify-content:flex-end;
    background:linear-gradient(
        to top,
        rgba(0,0,0,0.7),
        rgba(0,0,0,0.05)
    );
    color:white;
}

.activity-title{
    font-size:14px;
    font-weight:700;
}

.activity-price{
    font-size:13px;
}

/* =========================================
   REMOVE BUTTON
========================================= */

.remove-btn{
    position:absolute;
    top:8px;
    right:8px;
    width:28px;
    height:28px;
    border:none;
    border-radius:50%;
    background:white;
    color:red;
    font-weight:700;
    cursor:pointer;
    z-index:10;
}

/* =========================================
   RIGHT PANEL
========================================= */

.right-panel{
    display:flex;
    flex-direction:column;
    gap:20px;
}

.card{
    background:white;
    padding:25px;
    border-radius:30px;
    box-shadow:0 10px 30px rgba(0,0,0,0.06);
}

.card h3{
    margin-bottom:15px;
}

.total-budget{
    font-size:38px;
    font-weight:700;
    color:orange;
}

.tip{
    background:#f7f4ef;
    padding:15px;
    border-radius:18px;
    margin-top:10px;
}

/* =========================================
   MODAL
========================================= */

.modal{
    position:fixed;
    inset:0;
    background:rgba(0,0,0,0.45);
    display:none;
    justify-content:center;
    align-items:center;
    z-index:999;
}

.modal-content{
    width:950px;
    background:white;
    border-radius:35px;
    padding:30px;
    position:relative;
}

.close-btn{
    position:absolute;
    top:20px;
    right:20px;
    width:40px;
    height:40px;
    border:none;
    border-radius:50%;
    background:#f4f1ec;
    cursor:pointer;
    font-size:20px;
}

.modal-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:25px;
}

/* =========================================
   CATEGORY TAB
========================================= */

.category-tabs{
    display:flex;
    gap:10px;
    margin-bottom:20px;
}

.category-btn{
    flex:1;
    padding:14px;
    border:none;
    border-radius:15px;
    background:#f4f1ec;
    cursor:pointer;
    font-weight:600;
    transition:0.3s;
}

.category-btn.active{
    background:orange;
    color:white;
}

/* =========================================
   DESTINATION
========================================= */

.destination-list{
    max-height:500px;
    overflow-y:auto;
}

.destination-item{
    display:flex;
    align-items:center;
    gap:15px;
    padding:12px;
    border-radius:18px;
    cursor:pointer;
    margin-bottom:10px;
    transition:0.2s;
}

.destination-item:hover{
    background:#f7f4ef;
}

.destination-item img{
    width:80px;
    height:80px;
    border-radius:15px;
    object-fit:cover;
}

.destination-item.active{
    background:#fff3df;
    border:2px solid orange;
}

.preview-box img{
    width:100%;
    height:260px;
    border-radius:20px;
    object-fit:cover;
}

.form-group{
    margin-top:15px;
}

.form-group label{
    display:block;
    margin-bottom:6px;
    font-size:14px;
    color:#666;
}

.form-group input,
.form-group select{
    width:100%;
    padding:14px;
    border-radius:15px;
    border:1px solid #ddd;
    font-family:'Poppins';
}

.modal-buttons{
    display:flex;
    gap:15px;
    margin-top:20px;
}

.modal-buttons button{
    flex:1;
    padding:15px;
    border:none;
    border-radius:18px;
    font-weight:600;
    cursor:pointer;
}

.cancel-btn{
    background:#f1f1f1;
}

.confirm-btn{
    background:orange;
    color:white;
}

/* =========================================
   BEAUTIFUL NOTIFICATION
========================================= */

.custom-notification{

    position:fixed;

    top:30px;
    right:30px;

    min-width:320px;

    padding:18px 22px;

    border-radius:20px;

    color:white;

    display:flex;
    align-items:center;
    gap:15px;

    font-family:'Poppins',sans-serif;

    box-shadow:0 15px 40px rgba(0,0,0,0.25);

    z-index:99999;

    transform:translateX(400px);

    opacity:0;

    transition:all 0.4s ease;
}

.custom-notification.show{

    transform:translateX(0);

    opacity:1;
}

.notif-icon{

    width:38px;
    height:38px;

    border-radius:50%;

    background:rgba(255,255,255,0.2);

    display:flex;
    align-items:center;
    justify-content:center;

    font-size:18px;
    font-weight:700;

    flex-shrink:0;
}

.notif-text{

    font-size:15px;
    font-weight:500;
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
            <a href="/attractions">Attractions</a>
            <a href="/trip-planner" class="active">Trip Planner</a>
        </div>
    </div>

    <div class="profile">

        @if(Auth::check())

        <a href="/profile">
            <img src="{{ asset('assets/img/pfp.jpg') }}">
        </a>

        @else

        <a href="{{ route('login') }}">
            <img src="{{ asset('assets/img/pfp.jpg') }}">
        </a>

        @endif

    </div>

</div>

<!-- MAIN -->
<div class="main">

    <!-- LEFT -->
    <div class="left-panel">

        <div class="top-bar">

            <div class="input-box">
                <label>Start Date</label>
                <input type="date" id="startDate">
            </div>

            <div class="input-box">
                <label>End Date</label>
                <input type="date" id="endDate">
            </div>

            <button class="save-btn" onclick="savePlanner()">
                Save Planner
            </button>

            <button class="add-btn" onclick="openModal()">
                + Add Activity
            </button>

        </div>

        <!-- PLANNER -->
        <div class="planner-wrapper">

            <div class="time-header" id="timeHeader"></div>

            <div class="planner-body" id="plannerBody"></div>

        </div>

    </div>

    <!-- RIGHT -->
    <div class="right-panel">

        <div class="card">
            <h3>Total Budget</h3>

            <div class="total-budget" id="totalBudget">
                RM 0
            </div>
        </div>

        <div class="card">

            <h3>Travel Tips</h3>

            <div class="tip">
                Visit KLCC during sunset for best skyline view.
            </div>

            <div class="tip">
                Use Grab for easier transportation in Kuala Lumpur.
            </div>

            <div class="tip">
                Plan indoor attractions during rainy season.
            </div>

        </div>

    </div>

</div>

<!-- MODAL -->
<div class="modal" id="modal">

    <div class="modal-content">

        <button class="close-btn" onclick="closeModal()">
            ×
        </button>

        <div class="modal-grid">

            <!-- LEFT -->
            <div>

                <div class="category-tabs">

                    <button
                        class="category-btn active"
                        id="hotelTab"
                        onclick="changeCategory('Hotel')">
                        Hotels
                    </button>

                    <button
                        class="category-btn"
                        id="attractionTab"
                        onclick="changeCategory('Attraction')">
                        Attractions
                    </button>

                </div>

                <div
                    class="destination-list"
                    id="destinationList">
                </div>

            </div>

            <!-- RIGHT -->
            <div>

                <div class="preview-box">

                    <img
                        id="previewImage"
                        src="{{ asset('assets/img/hotel1.jpg') }}">

                </div>

                <div class="form-group">

                    <label id="guestLabel">
                        Total No. Of Rooms
                    </label>

                    <input
                        type="number"
                        id="guestCount"
                        value="1"
                        min="1">

                </div>

                <div class="form-group">

                    <label>Select Day</label>

                    <select id="selectedDay"></select>

                </div>

                <div class="form-group">

                    <label>Select Time</label>

                    <select id="selectedTime"></select>

                </div>

                <div class="form-group">

                    <label>Total Cost</label>

                    <input
                        type="text"
                        id="totalCost"
                        readonly>

                </div>

                <div class="modal-buttons">

                    <button
                        class="cancel-btn"
                        onclick="closeModal()">

                        Cancel

                    </button>

                    <button
                        class="confirm-btn"
                        onclick="saveActivity()">

                        Save Activity

                    </button>

                </div>

            </div>

        </div>

    </div>

</div>

<script>

const destinations = [

    // HOTELS
    {
        name:"The RuMa Hotel",
        type:"Hotel",
        price:350,
        img:"hotel1.jpg"
    },

    {
        name:"Hilton Hotel KL",
        type:"Hotel",
        price:300,
        img:"hotel2.jpg"
    },

    {
        name:"Element KL",
        type:"Hotel",
        price:220,
        img:"hotel3.jpg"
    },

    {
        name:"St Regis KL",
        type:"Hotel",
        price:500,
        img:"hotel4.jpg"
    },

    {
        name:"Quill Residences",
        type:"Hotel",
        price:250,
        img:"hotel5.jpg"
    },

    {
        name:"Aloft Hotel KL",
        type:"Hotel",
        price:280,
        img:"hotel6.jpg"
    },

    {
        name:"Hyatt Centric KL",
        type:"Hotel",
        price:420,
        img:"hotel7.jpg"
    },

    {
        name:"Star Suites KLCC",
        type:"Hotel",
        price:390,
        img:"hotel8.jpg"
    },

    // ATTRACTIONS
    {
        name:"KLCC Twin Towers",
        type:"Attraction",
        price:80,
        img:"klcc.jpg"
    },

    {
        name:"Aquaria KLCC",
        type:"Attraction",
        price:75,
        img:"aquaria.jpg"
    },

    {
        name:"Batu Caves",
        type:"Attraction",
        price:0,
        img:"batu.jpg"
    },

    {
        name:"Central Market",
        type:"Attraction",
        price:15,
        img:"pasarseni.jpg"
    },

    {
        name:"KL Bird Park",
        type:"Attraction",
        price:65,
        img:"birdpark.jpg"
    },

    {
        name:"National Museum",
        type:"Attraction",
        price:20,
        img:"museum.jpg"
    },

    {
        name:"KL Tower",
        type:"Attraction",
        price:49,
        img:"tower.jpg"
    },

    {
        name:"National Mosque",
        type:"Attraction",
        price:0,
        img:"mosque.jpg"
    }

];

const times = [
    "8AM","9AM","10AM","11AM",
    "12PM","1PM","2PM","3PM",
    "4PM","5PM","6PM","7PM","8PM"
];

let plannerData = {};
let selectedDestination = null;
let currentCategory = "Hotel";

/* =========================================
   GENERATE PLANNER
========================================= */

function generatePlanner(){

    const startDate =
        document.getElementById("startDate").value;

    const endDate =
        document.getElementById("endDate").value;

    if(!startDate || !endDate){
        return;
    }

    const start = new Date(startDate);
    const end = new Date(endDate);

    let headerHTML = `<div class="time-empty"></div>`;

    times.forEach(time=>{

        headerHTML += `
        <div class="time-cell">${time}</div>
        `;
    });

    document.getElementById("timeHeader")
    .innerHTML = headerHTML;

    let bodyHTML = "";

    let current = new Date(start);

    while(current <= end){

        const dayName =
            current.toLocaleDateString(
                'en-US',
                { weekday:'long' }
            );

        const dateText =
            current.toLocaleDateString(
                'en-US',
                {
                    day:'numeric',
                    month:'short'
                }
            );

        bodyHTML += `
        <div class="day-row">

            <div class="day-info">

                <div class="day-name">
                    ${dayName}
                </div>

                <div class="day-date">
                    ${dateText}
                </div>

            </div>
        `;

        times.forEach((time,index)=>{

            const slotKey =
                current.toDateString() + "-" + index;

            const activity = plannerData[slotKey];

            bodyHTML += `<div class="slot">`;

            if(activity){

                bodyHTML += `

                <button
                    class="remove-btn"
                    onclick="removeActivity('${slotKey}')">
                    ×
                </button>

                <div class="activity-card">

                    <img src="/assets/img/${activity.img}">

                    <div class="activity-overlay">

                        <div class="activity-title">
                            ${activity.name}
                        </div>

                        <div class="activity-price">
                            RM ${activity.price}
                        </div>

                    </div>

                </div>
                `;
            }

            bodyHTML += `</div>`;
        });

        bodyHTML += `</div>`;

        current.setDate(current.getDate()+1);
    }

    document.getElementById("plannerBody")
    .innerHTML = bodyHTML;

    updateBudget();
}

/* =========================================
   OPEN/CLOSE MODAL
========================================= */

function openModal(){

    if(
        !document.getElementById("startDate").value ||
        !document.getElementById("endDate").value
    ){

        showNotification(
            "Please select trip dates first!",
            "error"
        );

        return;
    }

    document.getElementById("modal").style.display = "flex";

    loadDestinations();
    loadDays();
    loadTimes();
}

function closeModal(){

    document.getElementById("modal").style.display = "none";
}

/* =========================================
   CATEGORY TAB
========================================= */

function changeCategory(category){

    currentCategory = category;

    document
        .getElementById("hotelTab")
        .classList.remove("active");

    document
        .getElementById("attractionTab")
        .classList.remove("active");

    if(category === "Hotel"){

        document
            .getElementById("hotelTab")
            .classList.add("active");

        document
            .getElementById("guestLabel")
            .innerText = "Total No. Of Rooms";

    }else{

        document
            .getElementById("attractionTab")
            .classList.add("active");

        document
            .getElementById("guestLabel")
            .innerText = "Total Guests";
    }

    loadDestinations();
}

/* =========================================
   LOAD DESTINATIONS
========================================= */

function loadDestinations(){

    let html = "";

    const filtered =
        destinations.filter(
            item => item.type === currentCategory
        );

    filtered.forEach((item,index)=>{

        html += `

        <div
            class="destination-item"
            onclick="selectDestination('${item.name}')">

            <img src="/assets/img/${item.img}">

            <div>

                <h4>${item.name}</h4>

                <p>RM ${item.price}</p>

            </div>

        </div>
        `;
    });

    document.getElementById("destinationList")
    .innerHTML = html;
}

/* =========================================
   SELECT DESTINATION
========================================= */

function selectDestination(name){

    selectedDestination =
        destinations.find(
            item => item.name === name
        );

    document.getElementById("previewImage")
    .src =
        "/assets/img/" + selectedDestination.img;

    updateCost();

    document
        .querySelectorAll(".destination-item")
        .forEach(el=>el.classList.remove("active"));

    event.currentTarget.classList.add("active");
}

/* =========================================
   LOAD DAYS
========================================= */

function loadDays(){

    let start = new Date(
        document.getElementById("startDate").value
    );

    let end = new Date(
        document.getElementById("endDate").value
    );

    let html = "";

    while(start <= end){

        html += `
        <option value="${start.toDateString()}">
            ${start.toDateString()}
        </option>
        `;

        start.setDate(start.getDate()+1);
    }

    document.getElementById("selectedDay")
    .innerHTML = html;
}

/* =========================================
   LOAD TIMES
========================================= */

function loadTimes(){

    let html = "";

    times.forEach((time,index)=>{

        html += `
        <option value="${index}">
            ${time}
        </option>
        `;
    });

    document.getElementById("selectedTime")
    .innerHTML = html;
}

/* =========================================
   UPDATE COST
========================================= */

function updateCost(){

    if(!selectedDestination){
        return;
    }

    const guests =
        document.getElementById("guestCount").value;

    const total =
        selectedDestination.price * guests;

    document.getElementById("totalCost")
    .value = "RM " + total;
}

document
    .getElementById("guestCount")
    .addEventListener("input", updateCost);

/* =========================================
   SAVE ACTIVITY
========================================= */

function saveActivity(){

    if(!selectedDestination){

        showNotification(
            "Please select destination first!",
            "error"
        );

        return;
    }

    const day =
        document.getElementById("selectedDay").value;

    const time =
        document.getElementById("selectedTime").value;

    const guests =
        document.getElementById("guestCount").value;

    const slotKey = day + "-" + time;

    plannerData[slotKey] = {

        name:selectedDestination.name,

        img:selectedDestination.img,

        price:selectedDestination.price * guests
    };

    generatePlanner();

    closeModal();

    showNotification(
        "Activity added successfully!",
        "success"
    );
}

/* =========================================
   REMOVE ACTIVITY
========================================= */

function removeActivity(key){

    delete plannerData[key];

    generatePlanner();

    showNotification(
        "Activity removed",
        "error"
    );
}

/* =========================================
   TOTAL BUDGET
========================================= */

function updateBudget(){

    let total = 0;

    Object.values(plannerData).forEach(item=>{

        total += item.price;
    });

    document.getElementById("totalBudget")
    .innerText = "RM " + total;
}

/* =========================================
   SAVE PLANNER
========================================= */

async function savePlanner(){

    if(Object.keys(plannerData).length === 0){

        showNotification(
            "Please add at least 1 activity first!",
            "error"
        );

        return;
    }

    const tripName =
        prompt("Enter your trip name");

    if(!tripName){

        showNotification(
            "Trip save cancelled",
            "error"
        );

        return;
    }

    showNotification(
        "Saving your planner...",
        "loading"
    );

    localStorage.setItem(
        "plannerData",
        JSON.stringify(plannerData)
    );

    localStorage.setItem(
        "tripName",
        tripName
    );

    setTimeout(() => {

        showNotification(
            "Trip planner saved successfully!",
            "success"
        );

    }, 1200);
}

/* =========================================
   BEAUTIFUL NOTIFICATION
========================================= */

function showNotification(message, type){

    const oldNotif =
        document.querySelector(".custom-notification");

    if(oldNotif){
        oldNotif.remove();
    }

    const notif =
        document.createElement("div");

    notif.className = "custom-notification";

    let bgColor = "#222";
    let icon = "✓";

    if(type === "success"){
        bgColor = "#16a34a";
        icon = "✓";
    }

    if(type === "error"){
        bgColor = "#dc2626";
        icon = "✕";
    }

    if(type === "loading"){
        bgColor = "#f59e0b";
        icon = "⟳";
    }

    notif.innerHTML = `
    
    <div class="notif-icon">
        ${icon}
    </div>

    <div class="notif-text">
        ${message}
    </div>
    `;

    notif.style.background = bgColor;

    document.body.appendChild(notif);

    setTimeout(() => {
        notif.classList.add("show");
    }, 100);

    setTimeout(() => {

        notif.classList.remove("show");

        setTimeout(() => {
            notif.remove();
        }, 400);

    }, 3000);
}

/* =========================================
   LOAD STORAGE
========================================= */

window.onload = function(){

    const saved =
        localStorage.getItem("plannerData");

    if(saved){

        plannerData = JSON.parse(saved);
    }
};

/* =========================================
   DATE CHANGE
========================================= */

document
    .getElementById("startDate")
    .addEventListener("change", generatePlanner);

document
    .getElementById("endDate")
    .addEventListener("change", generatePlanner);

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