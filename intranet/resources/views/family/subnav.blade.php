{{-- Enlaces entre las páginas de la zona de familias, solo para el administrador
     (la familia ya los tiene en el menú). --}}
@auth('admin')
    <div class="aviso">
        Estás viendo la zona de familias como administrador:
        <a href="{{ route('family.meetings') }}">Encuentros</a> ·
        <a href="{{ route('family.requests') }}">Solicitudes de todas las familias</a>
        (para cambiar su estado ve a <a href="{{ route('requests.index') }}">Solicitudes</a>).
    </div>
@endauth
