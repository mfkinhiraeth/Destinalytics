<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Destinalytics') }}</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>

        body{
            margin:0;
            font-family:'Poppins',sans-serif;
            background:#f4f1ec;
            overflow-x:hidden;
        }

        .auth-container{
            min-height:100vh;
            display:grid;
            grid-template-columns:1fr 1fr;
        }

        /* LEFT SIDE */
        .auth-left{
            background:
            linear-gradient(rgba(0,0,0,0.45),rgba(0,0,0,0.45)),
            url('{{ asset("assets/img/kuala_lumpur_3.jpg") }}');

            background-size:cover;
            background-position:center;

            display:flex;
            align-items:center;
            justify-content:center;

            color:white;
            padding:60px;
            position:relative;
        }

        .overlay-content{
            max-width:500px;
        }

        .overlay-content img{
            width:80px;
            margin-bottom:20px;
        }

        .overlay-content h1{
            font-size:52px;
            line-height:1.2;
            margin-bottom:20px;
        }

        .overlay-content span{
            color:orange;
        }

        .overlay-content p{
            font-size:16px;
            line-height:1.8;
            color:#e5e7eb;
        }

        /* RIGHT SIDE */
            margin-top:20px;
            color:#6b7280;
        }

        .bottom-link a{
            color:#ea580c;
            font-weight:600;
            text-decoration:none;
        }

        .remember-row{
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:15px;
        }

        .remember-row label{
            margin:0;
            display:flex;
            align-items:center;
            gap:8px;
            font-size:14px;
        }

        .remember-row input{
            width:auto;
            margin:0;
        }

        .forgot-link{
            text-decoration:none;
            color:#ea580c;
            font-size:14px;
            font-weight:500;
        }

        .validation-errors{
            background:#fee2e2;
            color:#b91c1c;
            padding:12px 15px;
            border-radius:12px;
            margin-bottom:20px;
            font-size:14px;
        }

        @media(max-width:900px){

            .auth-container{
                grid-template-columns:1fr;
            }

            .auth-left{
                display:none;
            }

            .auth-right{
                padding:20px;
            }

            .auth-card{
                padding:30px;
            }
        }

    </style>
</head>
<body>

<div class="auth-container">

    <!-- LEFT -->
    <div class="auth-left">

        <div class="overlay-content">

            <img src="{{ asset('assets/img/icons/logo.png') }}">

            <h1>
                Explore <span>Kuala Lumpur</span><br>
                with Destinalytics
            </h1>

            <p>
                Discover hotels, attractions, smart trip planning,
                and personalized travel experiences with a modern
                tourism analytics platform.
            </p>

        </div>

    </div>

    <!-- RIGHT -->
    <div class="auth-right">

        <div class="auth-card">
            {{ $slot }}
        </div>

    </div>

</div>

</body>
</html>