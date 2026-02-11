@extends('layout.layout')

@section('title')
    Contáctanos
@endsection

@section('content')
<div class="contact-container">
    <h1>Contáctanos</h1>
    <p class="lead">¿Tienes alguna pregunta o sugerencia? Envíanos un mensaje y te responderemos lo antes posible.</p>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('contact.store') }}" method="POST" class="contact-form">
        @csrf

        <div class="form-group">
            <label for="name">Nombre *</label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ auth()->check() ? auth()->user()->name : old('name') }}"
                class="form-control @error('name') is-invalid @enderror"
                {{ auth()->check() ? 'readonly' : '' }}
                required
            >
            @error('name') <span class="error-message">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label for="email">Email *</label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ auth()->check() ? auth()->user()->email : old('email') }}"
                class="form-control @error('email') is-invalid @enderror"
                {{ auth()->check() ? 'readonly' : '' }}
                required
            >
            @error('email') <span class="error-message">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label for="message">Mensaje *</label>
            <textarea
                id="message"
                name="message"
                rows="8"
                class="form-control @error('message') is-invalid @enderror"
                placeholder="Escribe tu mensaje aquí..."
                required
            >{{ old('message') }}</textarea>
            @error('message') <span class="error-message">{{ $message }}</span> @enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-submit">Enviar mensaje</button>
        </div>
    </form>
</div>
@endsection
