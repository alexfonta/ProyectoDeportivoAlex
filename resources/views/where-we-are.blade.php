@extends('layout.layout')

@section('title')
    Dónde estamos
@endsection

@section('content')
<div class="location-container">
    <h1>Dónde estamos</h1>
    <p class="lead">Visita nuestra sede del Team Vitality en París.</p>

    <div class="location-info">
        <h3>Team Vitality HQ</h3>
        <p><strong>Dirección:</strong> París, Francia</p>
        <p><strong>Horario:</strong> Lunes a Viernes, 9:00 - 18:00</p>
    </div>

    <div class="map-container">
        <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d83998.94722687787!2d2.277020949843728!3d48.85893696206892!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x47e66e1f06e2b005%3A0x40b82c3688c9460!2sPar%C3%ADs%2C%20Francia!5e0!3m2!1ses!2ses!4v1707652800000!5m2!1ses!2ses"
            width="100%"
            height="450"
            style="border:0;"
            allowfullscreen=""
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade">
        </iframe>
    </div>
</div>

<style>
.location-container {
    max-width: 1000px;
    margin: 40px auto;
    padding: 20px;
    background: white;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.location-container h1 {
    color: #2d3436;
    margin-bottom: 10px;
}

.location-container .lead {
    color: #636e72;
    font-size: 18px;
    margin-bottom: 30px;
}

.location-info {
    margin: 30px 0;
    padding: 20px;
    background: #f8f9fa;
    border-left: 4px solid #f1c40f;
}

.location-info h3 {
    margin-top: 0;
    color: #2d3436;
}

.location-info p {
    margin: 8px 0;
    color: #636e72;
}

.map-container {
    margin-top: 30px;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}
</style>
@endsection
