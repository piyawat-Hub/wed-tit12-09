@extends('layouts.app')

@section('title', 'การ์ดถึง ' . $to)

@section('content')

<style>
    body {
        background: #171717;
        color: #ddd;
        font-family: Arial, sans-serif;
    }

    .card {
        max-width: 650px;
        margin: 60px auto;
        padding: 40px;
        background: linear-gradient(145deg, #d4c4a3, #a99570);
        border: 8px double #51402c;
        border-radius: 5px;
        box-shadow: 0 10px 35px rgba(0,0,0,0.7);
        color: #29251e;
        text-align: center;
        position: relative;
    }

    .card h1 {
        color: #702626;
        font-size: 32px;
        letter-spacing: 3px;
        border-bottom: 2px solid #70543a;
        padding-bottom: 15px;
    }

    .card h2 {
        margin-top: 35px;
        font-size: 25px;
        color: #443321;
    }

    .wish {
        margin: 35px 0;
        padding: 25px;
        background: rgba(255,255,255,0.2);
        border-left: 5px solid #842b2b;
        font-size: 20px;
        line-height: 1.8;
        text-align: left;
        min-height: 80px;
    }

    .sender {
        text-align: right;
        font-size: 18px;
        margin-top: 30px;
        color: #702626;
        font-weight: bold;
    }

    .stamp {
        display: inline-block;
        border: 2px solid #842b2b;
        color: #842b2b;
        padding: 8px 15px;
        transform: rotate(-8deg);
        font-weight: bold;
        letter-spacing: 2px;
        margin-top: 25px;
    }

    .new-card {
        display: inline-block;
        margin-top: 30px;
        padding: 13px 25px;
        background: #702626;
        color: white;
        text-decoration: none;
        border-radius: 4px;
        transition: 0.3s;
    }

    .new-card:hover {
        background: #a83232;
        transform: translateY(-3px);
    }

    .footer {
        margin-top: 30px;
        font-size: 12px;
        letter-spacing: 2px;
        color: #5c4a35;
    }
</style>

<div class="card">

    <h1>⚔ การ์ดอวยพร ⚔</h1>

    <div class="stamp">
        FIELD LETTER
    </div>

    <h2>ถึง {{ $to }}</h2>

    <div class="wish">
        {{ $wish }}
    </div>

    <p class="sender">
        ด้วยความปรารถนาดี<br>
        จาก {{ $from }}
    </p>

    <div class="footer">
        CIVIL WAR • MESSAGE FROM THE FRONTLINE
    </div>

    <a href="{{ route('card.index') }}" class="new-card">
        ⚔ สร้างการ์ดใหม่
    </a>

</div>

@endsection