{{-- request()->routeIs('meetings.*') es true si estamos en cualquier página de meetings.
     Así se añade la clase "activo" al enlace y se pinta en azul.
     Cada rol ve solo su menú: @auth('admin') = administrador, @auth = médico o familia. --}}
<nav>
    @auth('admin')
        <a href="{{ route('administrators.index') }}" class="{{ request()->routeIs('administrators.*') ? 'activo' : '' }}">Gestion administracion</a>
        <a href="{{ route('meetings.index') }}" class="{{ request()->routeIs('meetings.*') ? 'activo' : '' }}">Gestion Meetings</a>
        <a href="{{ route('presentations.index') }}" class="{{ request()->routeIs('presentations.*') ? 'activo' : '' }}">Gestion Presentacions</a>
        <a href="{{ route('publications.index') }}" class="{{ request()->routeIs('publications.*') ? 'activo' : '' }}">Publicaciones</a>
        <a href="{{ route('medics.index') }}" class="{{ request()->routeIs('medics.*') ? 'activo' : '' }}">Médicos</a>
        <a href="{{ route('families.index') }}" class="{{ request()->routeIs('families.*') ? 'activo' : '' }}">Familias</a>
        <a href="{{ route('requests.index') }}" class="{{ request()->routeIs('requests.*') ? 'activo' : '' }}">Solicitudes</a>
        {{-- El administrador también puede entrar en las zonas de médico y de familia --}}
        <a href="{{ route('medic.publications') }}" class="{{ request()->routeIs('medic.*') ? 'activo' : '' }}">Zona médicos</a>
        <a href="{{ route('family.meetings') }}" class="{{ request()->routeIs('family.*') ? 'activo' : '' }}">Zona familias</a>
    @endauth

    @auth('web')
        @if (Auth::user()->role === 'medic')
            <a href="{{ route('medic.publications') }}" class="{{ request()->routeIs('medic.publications') ? 'activo' : '' }}">Publicaciones</a>
            <a href="{{ route('medic.committee') }}" class="{{ request()->routeIs('medic.committee') ? 'activo' : '' }}">Comité de Expertos</a>
            <a href="{{ route('medic.profile') }}" class="{{ request()->routeIs('medic.profile') ? 'activo' : '' }}">Mi perfil</a>
        @elseif (Auth::user()->role === 'family')
            <a href="{{ route('family.meetings') }}" class="{{ request()->routeIs('family.meetings') ? 'activo' : '' }}">Encuentros</a>
            <a href="{{ route('family.requests') }}" class="{{ request()->routeIs('family.requests') ? 'activo' : '' }}">Mis solicitudes</a>
            <a href="{{ route('family.profile') }}" class="{{ request()->routeIs('family.profile') ? 'activo' : '' }}">Mi perfil</a>
        @endif
    @endauth

    {{-- Botón de salir para cualquiera que haya iniciado sesión.
         Es un formulario POST (no un enlace) para que nadie pueda cerrarte la sesión con un enlace. --}}
    @if (Auth::guard('admin')->check() || Auth::check())
        <form action="{{ route('logout') }}" method="POST" class="en-linea">
            @csrf
            <button type="submit" class="btn-salir">Salir</button>
        </form>
    @endif
</nav>
