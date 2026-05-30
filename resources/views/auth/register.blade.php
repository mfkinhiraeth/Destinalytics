<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Destinalytics Register</title>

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
    overflow:hidden;
}

/* MAIN */

.auth-container{
    display:flex;
    width:100%;
    height:100vh;
}

/* LEFT */

.auth-left{
    width:50%;
    background:
    linear-gradient(rgba(0,0,0,0.45),rgba(0,0,0,0.45)),
    url('{{ asset("assets/img/kuala_lumpur_3.jpg") }}');

    background-size:cover;
    background-position:center;

    display:flex;
    align-items:center;
    justify-content:center;

    padding:70px;
    color:white;
}

.overlay-content{
    max-width:520px;
}

.overlay-content img{
    width:90px;
    margin-bottom:25px;
}

.overlay-content h1{
    font-size:70px;
    line-height:1.05;
    margin-bottom:25px;
}

.overlay-content span{
    color:#ff9800;
}

.overlay-content p{
    line-height:1.9;
    color:#e5e7eb;
    font-size:18px;
}

/* RIGHT */

.auth-right{
    width:50%;
    display:flex;
    justify-content:center;
    align-items:center;
    background:#f8f6f1;
    padding:40px;
}

.auth-card{
    width:100%;
    max-width:480px;

    background:white;

    padding:50px;

    border-radius:35px;

    box-shadow:
    0 15px 40px rgba(0,0,0,0.08);
}

/* LOGO */

.auth-logo{
    display:flex;
    align-items:center;
    gap:15px;
    margin-bottom:30px;
}

.auth-logo img{
    width:55px;
}

.auth-logo h2{
    font-size:28px;
    color:#111827;
}

/* TITLE */

.auth-title{
    margin-bottom:35px;
}

.auth-title h3{
    font-size:40px;
    margin-bottom:8px;
}

.auth-title p{
    color:#6b7280;
}

/* INPUT */

label{
    display:block;
    margin-top:18px;
    margin-bottom:10px;

    font-size:14px;
    font-weight:600;
}

input{
    width:100%;
    padding:16px;

    border-radius:16px;
    border:1px solid #e5e7eb;

    background:#fafafa;

    font-size:15px;
}

input:focus{
    outline:none;
    border-color:#ff9800;

    box-shadow:
    0 0 0 4px rgba(255,152,0,0.15);
}

/* BUTTON */

.primary-btn{
    width:100%;
    padding:16px;

    border:none;
    border-radius:18px;

    margin-top:30px;

    background:
    linear-gradient(135deg,#ff9800,#f97316);

    color:white;

    font-size:16px;
    font-weight:600;

    cursor:pointer;
    transition:0.3s;
}

.primary-btn:hover{
    transform:translateY(-2px);

    box-shadow:
    0 15px 25px rgba(249,115,22,0.35);
}

/* BOTTOM */

.bottom-link{
    margin-top:28px;
    text-align:center;
    color:#6b7280;
}

.bottom-link a{
    color:#f97316;
    font-weight:600;
    text-decoration:none;
}

/* ERROR */

.validation-errors{
    background:#fee2e2;
    color:#b91c1c;

    padding:14px 18px;
    border-radius:15px;

    margin-bottom:20px;
}

/* MOBILE */

@media(max-width:900px){

    .auth-left{
        display:none;
    }

    .auth-right{
        width:100%;
    }

    .auth-card{
        padding:35px;
    }

    .auth-title h3{
        font-size:32px;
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
                Start Your <span>Kuala Lumpur</span>
                Journey Today
            </h1>

            <p>
                Create your Destinalytics account and explore smart tourism experiences,
                hotel comparisons, attractions, and personalized trip planning.
            </p>

        </div>

    </div>

    <!-- RIGHT -->
    <div class="auth-right">

        <div class="auth-card">

            <div class="auth-logo">

                <img src="{{ asset('assets/img/icons/logo.png') }}">

                <h2>Destinalytics</h2>

            </div>

            <div class="auth-title">

                <h3>Create Account</h3>

                <p>Register and begin planning your next adventure.</p>

            </div>

            @if ($errors->any())
                <div class="validation-errors">
                    <ul style="padding-left:18px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">

                @csrf

                <!-- NAME -->
                <label>Full Name</label>

                <input
                    type="text"
                    name="name"
                    placeholder="Enter your full name"
                    required
                >

                <!-- EMAIL -->
                <label>Email Address</label>

                <input
                    type="email"
                    name="email"
                    placeholder="Enter your email"
                    required
                >

                <!-- PASSWORD -->
                <label>Password</label>

                <input
                    type="password"
                    name="password"
                    placeholder="Create password"
                    required
                >

                <!-- CONFIRM PASSWORD -->
                <label>Confirm Password</label>

                <input
                    type="password"
                    name="password_confirmation"
                    placeholder="Confirm your password"
                    required
                >

                <!-- BUTTON -->
                <button type="submit" class="primary-btn">

                    Create Account

                </button>

            </form>

            <div class="bottom-link">

                Already have an account?

                <a href="{{ route('login') }}">

                    Login

                </a>

            </div>

        </div>

    </div>

</div>

</body>
</html>