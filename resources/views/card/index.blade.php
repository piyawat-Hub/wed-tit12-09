@extends('layouts.app')

@section('title', 'สร้างการ์ดอวยพร')

@section('content')

<style>
    body {
        background: #171717;
        color: #ddd;
        font-family: 'Arial', sans-serif;
    }

    .war-container {
        max-width: 600px;
        margin: 50px auto;
        padding: 35px;
        background: linear-gradient(145deg, #292929, #151515);
        border: 2px solid #70402f;
        border-radius: 8px;
        box-shadow: 0 0 25px rgba(130, 20, 20, 0.3);
    }

    .war-container h1 {
        text-align: center;
        color: #b83232;
        font-size: 32px;
        text-transform: uppercase;
        letter-spacing: 3px;
        border-bottom: 2px solid #70402f;
        padding-bottom: 15px;
        margin-bottom: 30px;
    }

    .subtitle {
        text-align: center;
        color: #999;
        font-size: 13px;
        letter-spacing: 2px;
        margin-bottom: 30px;
    }

    .form-group {
        margin-bottom: 22px;
    }

    .form-group label {
        display: block;
        color: #c7a77a;
        margin-bottom: 8px;
        font-weight: bold;
    }

    .form-group input {
        width: 100%;
        padding: 13px;
        box-sizing: border-box;
        background: #202020;
        border: 1px solid #665044;
        border-radius: 5px;
        color: white;
        outline: none;
        transition: 0.3s;
    }

    .form-group input:focus {
        border-color: #b83232;
        box-shadow: 0 0 10px rgba(184, 50, 50, 0.3);
    }

    .war-button {
        width: 100%;
        padding: 14px;
        background: #8b2525;
        color: white;
        border: none;
        border-radius: 5px;
        font-size: 17px;
        font-weight: bold;
        letter-spacing: 2px;
        cursor: pointer;
        transition: 0.3s;
    }

    .war-button:hover {
        background: #b83232;
        box-shadow: 0 0 15px rgba(184, 50, 50, 0.5);
        transform: translateY(-2px);
    }

    .footer-text {
        text-align: center;
        color: #777;
        font-size: 11px;
        margin-top: 25px;
        letter-spacing: 2px;
    }
</style>

<div class="war-container">

    <h1>⚔ สร้างการ์ดอวยพร ⚔</h1>

    <div class="subtitle">
        CIVIL WAR • MESSAGES FROM THE FRONTLINE
    </div>

    <form action="{{ route('card.index') }}" method="GET">

        <div class="form-group">
            <label for="to">✉ ส่งถึง</label>
            <input type="text" id="to" name="to"
                   placeholder="ชื่อผู้รับ..." required>
        </div>

        <div class="form-group">
            <label for="from">🎖 จาก</label>
            <input type="text" id="from" name="from"
                   placeholder="ชื่อผู้ส่ง..." required>
        </div>

        <div class="form-group">
            <label for="wish">📜 คำอวยพร</label>
            <input type="text" id="wish" name="wish"
                   placeholder="เขียนข้อความของคุณ..." required>
        </div>

        <button type="submit" class="war-button">
            ⚔ สร้างการ์ด ⚔
        </button>

    </form>

    <div class="footer-text">
        NO SOLDIER LEFT BEHIND • END OF TRANSMISSION
    </div>

</div>

@endsection