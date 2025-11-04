@extends('layouts.app')

@section('content')
<style>
    /* ----------------------------------------------------------------
    // GLOBAL STYLES & VARIABLES (Copied from Login)
    // ---------------------------------------------------------------- */
    :root {
        --primary-light: #74ebd5; /* Mint/Cyan */
        --primary-dark: #ACB6E5;  /* Blue-Lavender */
        --bg-dark: #12121e;
        --card-bg: rgba(255, 255, 255, 0.08);
        --card-border: rgba(255, 255, 255, 0.15);
    }
    
    body {
        /* Deep dark background with a subtle, cool gradient */
        background: var(--bg-dark);
        background-image: linear-gradient(135deg, #12121e 0%, #1a2a3a 70%, #0f1c2b 100%);
        color: #e0e0e0;
        min-height: 100vh;
        font-family: 'Inter', sans-serif;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    /* ----------------------------------------------------------------
    // GLASSMORPHIC CARD (Used the same class and styles)
    // ---------------------------------------------------------------- */
    .glass-card {
        background: var(--card-bg); /* Slight transparency */
        border-radius: 25px;
        box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
        backdrop-filter: blur(15px); /* Crucial glass effect */
        -webkit-backdrop-filter: blur(15px);
        border: 1px solid var(--card-border); /* Subtle light border */
        padding: 40px;
        width: 100%;
        max-width: 450px; /* Slightly wider for register fields */
        transition: transform 0.4s ease, box-shadow 0.4s ease;
    }

    /* Subtle hover effect on the card */
    .glass-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 40px 0 rgba(172, 182, 229, 0.2);
    }

    .glass-card h2 {
        font-weight: 800;
        color: #fff;
        margin-bottom: 35px;
        text-align: center;
        text-shadow: 0 0 10px var(--primary-dark);
        letter-spacing: 1px;
    }
    
    /* ----------------------------------------------------------------
    // FORM ELEMENTS (Used the same styles)
    // ---------------------------------------------------------------- */
    .form-control {
        background: rgba(255, 255, 255, 0.05); /* Very dark, slight transparency */
        border: 1px solid rgba(255, 255, 255, 0.1);
        color: #fff;
        border-radius: 15px;
        padding: 18px 15px;
        font-size: 16px;
        transition: border-color 0.3s, box-shadow 0.3s;
    }

    .form-control::placeholder {
        color: #a0a0a0;
    }

    .form-control:focus {
        background: rgba(255, 255, 255, 0.1);
        border-color: var(--primary-light);
        box-shadow: 0 0 15px rgba(116, 235, 213, 0.5); /* Mint glow on focus */
        color: #fff;
    }

    /* ----------------------------------------------------------------
    // ACTION BUTTON (GLOW EFFECT)
    // ---------------------------------------------------------------- */
    .btn-glow {
        background: linear-gradient(90deg, var(--primary-dark) 0%, var(--primary-light) 100%);
        color: var(--bg-dark); /* Dark text contrasts with light button */
        border: none;
        border-radius: 25px;
        padding: 14px;
        font-weight: 700;
        letter-spacing: 0.5px;
        transition: all 0.4s ease;
        box-shadow: 0 0 20px rgba(116, 235, 213, 0.6); /* Initial glow */
        cursor: pointer;
    }
    
    .btn-glow:hover {
        /* Enhance glow and lift button on hover */
        background: linear-gradient(90deg, var(--primary-light) 0%, var(--primary-dark) 100%);
        box-shadow: 0 0 30px rgba(116, 235, 213, 0.8), 0 0 10px rgba(172, 182, 229, 0.8);
        transform: scale(1.02);
    }

    /* ----------------------------------------------------------------
    // LINKS
    // ---------------------------------------------------------------- */
    .text-center a {
        color: var(--primary-light);
        text-decoration: none;
        font-weight: 600;
        transition: color 0.3s;
    }
    .text-center a:hover {
        color: var(--primary-dark);
        text-decoration: underline;
    }
</style>

<div class="d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    <div class="glass-card">
        <h2>REGISTRATION</h2>
        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="mb-4">
                <input type="text" name="name" class="form-control" placeholder="Full Name" required>
            </div>

            <div class="mb-4">
                <input type="email" name="email" class="form-control" placeholder="Email Address" required>
            </div>

            <div class="mb-4">
                <input type="password" name="password" class="form-control" placeholder="Enter Password" required>
            </div>

            <div class="mb-4">
                <input type="password" name="password_confirmation" class="form-control" placeholder="Confirm Password" required>
            </div>

            <button type="submit" class="btn btn-glow w-100 mb-3"> Register</button>

            <p class="text-center mt-4 mb-0 text-white-50">
                Already registered? <a href="{{ route('login') }}">Login</a>
            </p>
        </form>
    </div>
</div>
@endsection
