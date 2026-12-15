{{-- request()->routeIs('meetings.*') es true si estamos en cualquier página de meetings.
     Así se añade la clase "activo" al enlace y se pinta en azul. --}}
<nav>
    <a href="{{ route('administrators.index') }}" class="{{ request()->routeIs('administrators.*') ? 'activo' : '' }}">Gestion administracion</a>
    <a href="{{ route('meetings.index') }}" class="{{ request()->routeIs('meetings.*') ? 'activo' : '' }}">Gestion Meetings</a>
    <a href="{{ route('presentations.index') }}" class="{{ request()->routeIs('presentations.*') ? 'activo' : '' }}">Gestion Presentacions</a>
    <a href="{{ route('publications.index') }}" class="{{ request()->routeIs('publications.*') ? 'activo' : '' }}">Publicaciones</a>
    <a href="{{ route('medics.index') }}" class="{{ request()->routeIs('medics.*') ? 'activo' : '' }}">Médicos</a>
    <a href="{{ route('families.index') }}" class="{{ request()->routeIs('families.*') ? 'activo' : '' }}">Familias</a>
    <a href="{{ route('requests.index') }}" class="{{ request()->routeIs('requests.*') ? 'activo' : '' }}">Solicitudes</a>
</nav>
