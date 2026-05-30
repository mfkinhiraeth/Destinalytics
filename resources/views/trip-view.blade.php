<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>View Trip Planner</title>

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
    padding:30px;
    color:#222;
}

.top-bar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:25px;
}

.back-btn{
    text-decoration:none;
    background:#222;
    color:white;
    padding:12px 20px;
    border-radius:14px;
    font-weight:600;
}

.trip-title{
    font-size:32px;
    font-weight:700;
    margin-bottom:10px;
}

.trip-info{
    color:#666;
    margin-bottom:8px;
}

.budget-box{
    margin-top:15px;
    background:white;
    display:inline-block;
    padding:14px 20px;
    border-radius:18px;
    box-shadow:0 6px 18px rgba(0,0,0,0.06);
    font-weight:600;
    color:orange;
    font-size:22px;
}

.planner-wrapper{
    margin-top:30px;
    background:white;
    border-radius:25px;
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
    border-left:1px solid #eee;
    color:#666;
    font-size:14px;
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
    border-left:1px solid #eee;
    padding:8px;
    position:relative;
}

.activity-card{
    height:130px;
    border-radius:18px;
    overflow:hidden;
    position:relative;
    box-shadow:0 8px 20px rgba(0,0,0,0.12);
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
    background:linear-gradient(
        to top,
        rgba(0,0,0,0.75),
        rgba(0,0,0,0.05)
    );
    color:white;
    display:flex;
    flex-direction:column;
    justify-content:flex-end;
    padding:12px;
}

.activity-title{
    font-size:14px;
    font-weight:700;
}

.activity-price{
    font-size:13px;
}

.empty-message{
    padding:40px;
    text-align:center;
    color:#777;
    font-size:18px;
}

</style>
</head>

<body>

<div class="top-bar">

    <div>
        <div class="trip-title">
            {{ $trip->trip_name }}
        </div>

        <div class="trip-info">
            {{ $trip->start_date }}
            →
            {{ $trip->end_date }}
        </div>

        <div class="budget-box">
            Total Budget: RM {{ $trip->total_budget }}
        </div>
    </div>

    <a href="/profile" class="back-btn">
        Back To Profile
    </a>

</div>

<div class="planner-wrapper">

    <div class="time-header" id="timeHeader"></div>

    <div id="plannerBody"></div>

</div>

<script>

const plannerData = @json($plannerData);

console.log(plannerData);

const times = [
    "8AM","9AM","10AM","11AM",
    "12PM","1PM","2PM","3PM",
    "4PM","5PM","6PM","7PM","8PM"
];

function generatePlanner(){

    const startParts =
        "{{ $trip->start_date }}".split('-');

    const endParts =
        "{{ $trip->end_date }}".split('-');

    const start = new Date(
        startParts[0],
        startParts[1] - 1,
        startParts[2]
    );

    const end = new Date(
        endParts[0],
        endParts[1] - 1,
        endParts[2]
    );

    let headerHTML = `<div></div>`;

    times.forEach(time => {

        headerHTML += `
            <div class="time-cell">
                ${time}
            </div>
        `;
    });

    document.getElementById("timeHeader")
    .innerHTML = headerHTML;

    let bodyHTML = "";

    let current = new Date(start);

    while(current <= end){

        const year = current.getFullYear();

        const month = String(
            current.getMonth() + 1
        ).padStart(2,'0');

        const day = String(
            current.getDate()
        ).padStart(2,'0');

        const formattedDate =
            `${year}-${month}-${day}`;

        bodyHTML += `
        <div class="day-row">

            <div class="day-info">

                <h3>
                    ${current.toLocaleDateString(
                        'en-US',
                        { weekday:'long' }
                    )}
                </h3>

                <p>
                    ${formattedDate}
                </p>

            </div>
        `;

        times.forEach((time,index)=>{

            const key =
                `${formattedDate}-${index}`;

            const activity =
                plannerData[key];

            console.log("KEY:", key);
            console.log("ACTIVITY:", activity);

            bodyHTML += `<div class="slot">`;

            if(activity){

                bodyHTML += `

                <div class="activity-card">

                    <img src="/assets/img/${activity.img}">

                    <div class="activity-overlay">

                        <strong>
                            ${activity.name}
                        </strong>

                        <span>
                            RM ${activity.price}
                        </span>

                    </div>

                </div>
                `;
            }

            bodyHTML += `</div>`;
        });

        bodyHTML += `</div>`;

        current.setDate(
            current.getDate() + 1
        );
    }

    document.getElementById("plannerBody")
    .innerHTML = bodyHTML;
}

generatePlanner();

</script>

</body>
</html>