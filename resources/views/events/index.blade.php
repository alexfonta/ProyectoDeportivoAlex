@extends('layout.layout')

@section('title')
    Eventos
@endsection

@section('content')
    <div class="events-container">
        <h1>Próximos Eventos</h1>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @auth
            @if(auth()->user()->rol === 'admin')
                <p><a class="create-event-btn" href="{{ route('events.create') }}">+ Crear Nuevo Evento</a></p>
            @endif
        @endauth

        @if ($events->count() > 0)
            <div class="events-list">
                @foreach ($events as $event)
                    <div class="event-card">
                        <h3>
                            <a href="{{ route('events.show', $event) }}">{{ $event->name }}</a>
                        </h3>
                        <p><strong>Fecha:</strong> {{ $event->date }}</p>
                        <p><strong>Hora:</strong> {{ $event->hour }}</p>
                        <p><strong>Tipo:</strong> {{ ucfirst($event->type) }}</p>

                        @auth
                            @if($event->likes->contains(auth()->id()))
                                <form action="{{ route('events.unlike', $event) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="background: red; color: white; border: none; padding: 5px 10px; cursor: pointer;">No me gusta</button>
                                </form>
                            @else
                                <form action="{{ route('events.like', $event) }}" method="POST" style="display: inline;">
                                    @csrf
                                    <button type="submit" style="background: green; color: white; border: none; padding: 5px 10px; cursor: pointer;">Me gusta</button>
                                </form>
                            @endif
                            <small>({{ $event->likes->count() }} likes)</small>
                        @endauth
                    </div>
                @endforeach
            </div>
        @else
            <p>No hay eventos próximos.</p>
        @endif
    </div>
@endsection
