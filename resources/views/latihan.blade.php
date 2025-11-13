<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Idola</title>
    <style>
        .container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
            margin: 20px;
        }
        .card {
            width: 18rem;
            border: 1px solid #ddd;
            border-radius: 8px;
            overflow: hidden;
            text-align: center;
            box-shadow: 0 2px 6px rgba(0,0,0,0.15);
        }
        .card img {
            width: 100%;
            height: 250px;
            object-fit: cover;
        }
        .card-body {
            padding: 10px;
        }
        .card-title {
            font-size: 18px;
            margin: 8px 0;
        }
        .card-text {
            font-size: 14px;
            color: #555;
        }
    </style>
</head>
<body>
    <h2 style="text-align:center;">Idola Favorit</h2>
    <div class="container">
        <!-- Foto 1 -->
        <div class="card">
            <img src="{{ asset('img/kai.jpg') }}" alt="Kai">
            <div class="card-body">
                <h5 class="card-title">Kai</h5>
                <p class="card-text">Member EXO yang dikenal karismatik.</p>
            </div>
        </div>

        <!-- Foto 2 -->
        <div class="card">
            <img src="{{ asset('img/jaeee.jpg') }}" alt="Baekhyun">
            <div class="card-body">
                <h5 class="card-title">Baekhyun</h5>
                <p class="card-text">Vokalis utama dengan suara emas.</p>
            </div>
        </div>

        <!-- Foto 3 -->
        <div class="card">
            <img src="{{ asset('img/kkl.jpeg') }}" alt="Chanyeol">
            <div class="card-body">
                <h5 class="card-title">Chanyeol</h5>
                <p class="card-text">Rapper dan multitalenta.</p>
            </div>
        </div>

        <!-- Foto 4 -->
        <div class="card">
            <img src="{{ asset('img/mark.jpg') }}" alt="Sehun">
            <div class="card-body">
                <h5 class="card-title">Sehun</h5>
                <p class="card-text">Maknae yang penuh pesona.</p>
            </div>
        </div>

        <!-- Foto 5 -->
        <div class="card">
            <img src="{{ asset('img/louis.jpg') }}" alt="Suho">
            <div class="card-body">
                <h5 class="card-title">Suho</h5>
                <p class="card-text">Leader yang bijaksana.</p>
            </div>
        </div>

        <!-- Foto 6 -->
        <div class="card">
            <img src="{{ asset('img/mark.jpg') }}" alt="D.O">
            <div class="card-body">
                <h5 class="card-title">D.O</h5>
                <p class="card-text">Vokal kuat dengan bakat akting.</p>
            </div>
        </div>
    </div>
</body>
</html>
