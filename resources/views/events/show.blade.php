@extends('layout.layout')

@section('title')
    EventsShow
@endsection

@section('content')
    <div class="event-detail-container">
        <h1>{{ $event->name }}</h1>

        <div class="event-info">
            <p><strong>Descripción:</strong> {{ $event->description }}</p>
            <p><strong>Fecha:</strong> {{ $event->date }}</p>
            <p><strong>Hora:</strong> {{ $event->hour }}</p>
            <p><strong>Tipo:</strong> {{ ucfirst($event->type) }}</p>
            <p><strong>Etiquetas:</strong> {{ $event->tags }}</p>

            @if($event->map)
                <div class="event-map">
                    {!! $event->map !!}
                </div>
            @endif
        </div>

        @auth
            <div style="margin: 20px 0; padding: 15px; background: #f0f0f0;">
                <h3>Me gusta</h3>
                @if($event->likes->contains(auth()->id()))
                    <form action="{{ route('events.unlike', $event) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" style="background: red; color: white; border: none; padding: 8px 15px; cursor: pointer;">Ya no me gusta</button>
                    </form>
                @else
                    <form action="{{ route('events.like', $event) }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" style="background: green; color: white; border: none; padding: 8px 15px; cursor: pointer;">Me gusta</button>
                    </form>
                @endif
                <p><strong>Total de likes: {{ $event->likes->count() }}</strong></p>
            </div>
        @endauth

        @if($event->players->count() > 0)
            <div style="margin: 20px 0; padding: 15px; background: #f9f9f9;">
                <h3>Jugadores participantes:</h3>
                <ul>
                    @foreach($event->players as $player)
                        <li>{{ $player->name }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="event-actions">
            <a href="{{ route('events.index') }}">← Volver a Eventos</a>

            @auth
                @if(auth()->user()->rol === 'admin')
                    <a href="{{ route('events.edit', $event) }}">Editar</a>
                    <form action="{{ route('events.destroy', $event) }}" method="POST" style="display: inline;" onsubmit="return confirm('¿Estás seguro de que quieres eliminar este evento?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Eliminar</button>
                    </form>
                @endif
            @endauth
        </div>
    </div>
@endsection
