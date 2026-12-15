{{-- Errores de validación.
     Cuando un controlador hace $request->validate() y algo falla,
     Laravel vuelve al formulario y deja los errores en $errors.
     Aquí los enseñamos todos juntos en una caja roja encima del formulario. --}}
@if ($errors->any())
    <div class="alerta-error" role="alert">
        <strong>Revisa estos campos:</strong>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
