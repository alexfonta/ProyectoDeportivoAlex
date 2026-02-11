@extends('layout.layout')

@section('title')
    Mensajes de Contacto
@endsection

@section('content')
<div class="contact-list-container">
    <h1>Mensajes de Contacto</h1>
    <p class="lead">Total de mensajes: {{ $contacts->count() }}</p>

    @if($contacts->count() > 0)
        <div class="contacts-list">
            @foreach($contacts as $contact)
                <div class="contact-message-card">
                    <div class="contact-header">
                        <div class="contact-info">
                            <strong>{{ $contact->name }}</strong>
                            <span class="contact-email">({{ $contact->email }})</span>
                        </div>
                        <span class="contact-date">{{ $contact->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                    <div class="contact-body">
                        <p>{{ $contact->message }}</p>
                    </div>
                    @if($contact->user_id)
                        <div class="contact-footer">
                            <small>Usuario registrado: {{ $contact->user->name ?? 'Desconocido' }}</small>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    @else
        <p>No hay mensajes de contacto.</p>
    @endif
</div>
@endsection
