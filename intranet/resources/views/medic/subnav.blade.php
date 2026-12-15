{{-- Enlaces entre las páginas de la zona de médicos.
     El médico ya los tiene en el menú; esto es para el administrador, que en su menú solo tiene "Zona médicos". --}}
@auth('admin')
    <div class="aviso">
        Estás viendo la zona de médicos como administrador (ves el Comité como si fueras miembro):
        <a href="{{ route('medic.publications') }}">Publicaciones</a> ·
        <a href="{{ route('medic.committee') }}">Comité de Expertos</a>
    </div>
@endauth
