<nav class="navbar">
    <div class="nav-left">
        <a href="{{route('index')}}" class="nav-logo">
            <img src="/images/vitalityLogoBackGround.png" alt="logo" class="logo" id="logonav">
        </a>
        <h1 class="nav-brand">TEAM VITALITY</h1>
        <a href="{{route('index')}}" class="nav-link">Inicio</a>
        <a href="{{route('contact.index')}}" class="nav-link">Contáctanos</a>
        <a href="{{route('location')}}" class="nav-link">Dónde estamos</a>

        @auth
            <a href="{{route('events.index')}}" class="nav-link">Eventos</a>
            <a href="{{route('players.index')}}" class="nav-link">Jugadores</a>
            @if(auth()->user()->rol === 'admin')
                <a href="{{route('players.create')}}" class="nav-link">Añadir Jugador</a>
            @endif

            @if(auth()->user()->rol === 'admin')
                <a href="{{route('contact.list')}}" class="nav-link nav-admin">Mensajes</a>
            @endif
        @endauth
    </div>

    <div class="nav-right">
        @auth
            <div class="nav-user-info">
                <span class="user-name">{{ auth()->user()->name }}</span>
                @if(auth()->user()->rol === 'admin')
                    <span class="user-role admin">Admin</span>
                @else
                    <span class="user-role user">Usuario</span>
                @endif
            </div>
            <a href="{{route('account')}}" class="nav-link">Mi Perfil</a>
            <form action="{{ route('logout') }}" method="POST" class="nav-logout-form">
                @csrf
                <button type="submit" class="btn-logout">Cerrar Sesión</button>
            </form>
        @else
            <a href="{{route('login.form')}}" class="nav-link">Iniciar Sesión</a>
            <a href="{{route('signup')}}" class="nav-link nav-signup">Registrarse</a>
        @endauth
    </div>
</nav>
