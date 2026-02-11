@extends('layout.layout')

@section('title')
    {{ $player->name }} - Detalles
@endsection

@section('content')
<div class="player-detail-container">
    <div class="player-detail-card">
        <div class="player-detail-header">
            <h1>{{ $player->name }}</h1>
            <div class="player-role-badge">{{ ucfirst($player->role) }}</div>
        </div>

        @if($player->photo)
        <div class="player-photo-wrapper">
            <img class="player-detail-photo" src="/storage/{{ $player->photo }}" alt="{{ $player->name }}">
        </div>
        @endif

        <div class="player-info-section">
            <h3>Información</h3>
            <div class="info-group">
                <span class="info-label">Edad:</span>
                <span>{{ $player->age }} años</span>
            </div>
            <div class="info-group">
                <span class="info-label">Rol:</span>
                <span>{{ ucfirst($player->role) }}</span>
            </div>
        </div>

        <div class="player-social-section">
            <h3>Redes Sociales</h3>
            <div class="social-links">
                @if($player->twitter)
                <a href="https://twitter.com/{{ $player->twitter }}" target="_blank" class="social-link">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" class="social-icon"><path d="M453.2 112L523.8 112L369.6 288.2L551 528L409 528L297.7 382.6L170.5 528L99.8 528L264.7 339.5L90.8 112L236.4 112L336.9 244.9L453.2 112zM428.4 485.8L467.5 485.8L215.1 152L173.1 152L428.4 485.8z"/></svg>
                    <span>{{ '@' . $player->twitter }}</span>
                </a>
                @endif

                @if($player->instagram)
                <a href="https://instagram.com/{{ $player->instagram }}" target="_blank" class="social-link">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" class="social-icon"><path d="M224.1 141c-63.6 0-114.9 51.3-114.9 114.9s51.3 114.9 114.9 114.9S339 319.5 339 255.9 287.7 141 224.1 141zm0 189.6c-41.1 0-74.7-33.5-74.7-74.7s33.5-74.7 74.7-74.7 74.7 33.5 74.7 74.7-33.6 74.7-74.7 74.7zm146.4-194.3c0 14.9-12 26.8-26.8 26.8-14.9 0-26.8-12-26.8-26.8s12-26.8 26.8-26.8 26.8 12 26.8 26.8zm76.1 27.2c-1.7-35.9-9.9-67.7-36.2-93.9-26.2-26.2-58-34.4-93.9-36.2-37-2.1-147.9-2.1-184.9 0-35.8 1.7-67.6 9.9-93.9 36.1s-34.4 58-36.2 93.9c-2.1 37-2.1 147.9 0 184.9 1.7 35.9 9.9 67.7 36.2 93.9s58 34.4 93.9 36.2c37 2.1 147.9 2.1 184.9 0 35.9-1.7 67.7-9.9 93.9-36.2 26.2-26.2 34.4-58 36.2-93.9 2.1-37 2.1-147.8 0-184.8zM398.8 388c-7.8 19.6-22.9 34.7-42.6 42.6-29.5 11.7-99.5 9-132.1 9s-102.7 2.6-132.1-9c-19.6-7.8-34.7-22.9-42.6-42.6-11.7-29.5-9-99.5-9-132.1s-2.6-102.7 9-132.1c7.8-19.6 22.9-34.7 42.6-42.6 29.5-11.7 99.5-9 132.1-9s102.7-2.6 132.1 9c19.6 7.8 34.7 22.9 42.6 42.6 11.7 29.5 9 99.5 9 132.1s2.7 102.7-9 132.1z"/></svg>
                    <span>{{ '@' . $player->instagram }}</span>
                </a>
                @endif

                @if($player->twitch)
                <a href="https://twitch.tv/{{ $player->twitch }}" target="_blank" class="social-link">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" class="social-icon"><path d="M391.17 103.47h-70.93v70.93h70.93zM285.59 103.47h-70.93v70.93h70.93zM120.12 0L24.06 91.4v329.2h106.06V512l96.06-91.4h79.99L485.94 241.6V0zm331.85 217.51l-79.99 79.99h-79.99l-70.93 70.93v-70.93H160.06V35.88h291.91z"/></svg>
                    <span>{{ '@' . $player->twitch }}</span>
                </a>
                @endif
            </div>
        </div>

        <div class="player-actions">
            <a href="{{ route('players.index') }}" class="btn-back">← Volver a la lista</a>
            @auth
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('players.edit', $player) }}" class="btn-edit">Editar jugador</a>
                @endif
            @endauth
        </div>
    </div>
</div>
@endsection
