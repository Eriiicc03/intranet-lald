<?php

// Mensajes de error de validación en castellano.
// Laravel usa este archivo porque en config/app.php el idioma es 'es'.
// :attribute se cambia por el nombre del campo (ver 'attributes' al final).
// Solo están las reglas que usamos en la intranet.

return [
    'accepted' => 'Debes aceptar :attribute.',
    'array' => 'El campo :attribute debe ser una lista.',
    'boolean' => 'El campo :attribute debe ser sí o no.',
    'confirmed' => 'La confirmación de :attribute no coincide.',
    'date' => 'El campo :attribute no es una fecha válida.',
    'email' => 'El campo :attribute debe ser un correo electrónico válido.',
    'exists' => 'El campo :attribute no existe.',
    'file' => 'El campo :attribute debe ser un archivo.',
    'image' => 'El campo :attribute debe ser una imagen.',
    'in' => 'El campo :attribute no es una opción válida.',
    'integer' => 'El campo :attribute debe ser un número entero.',
    'mimes' => 'El campo :attribute debe ser un archivo de tipo: :values.',
    'max' => [
        'file' => 'El campo :attribute no puede pesar más de :max KB.',
        'numeric' => 'El campo :attribute no puede ser mayor que :max.',
        'string' => 'El campo :attribute no puede tener más de :max caracteres.',
        'array' => 'El campo :attribute no puede tener más de :max elementos.',
    ],
    'min' => [
        'file' => 'El campo :attribute debe pesar al menos :min KB.',
        'numeric' => 'El campo :attribute debe ser al menos :min.',
        'string' => 'El campo :attribute debe tener al menos :min caracteres.',
        'array' => 'El campo :attribute debe tener al menos :min elementos.',
    ],
    'numeric' => 'El campo :attribute debe ser un número.',
    'required' => 'El campo :attribute es obligatorio.',
    'string' => 'El campo :attribute debe ser texto.',
    'unique' => 'Ya existe un registro con ese :attribute.',
    'url' => 'El campo :attribute debe ser una URL válida (empieza por http:// o https://).',

    // Nombres "bonitos" de los campos para los mensajes
    'attributes' => [
        'name' => 'nombre',
        'email' => 'correo electrónico',
        'password' => 'contraseña',
        'phone' => 'teléfono',
        'hospital' => 'hospital',
        'address' => 'población',
        'user' => 'usuario',
        'login' => 'usuario o correo',
        'title' => 'título',
        'speaker' => 'ponente',
        'date' => 'fecha',
        'time' => 'hora',
        'city' => 'ciudad',
        'description' => 'descripción',
        'pdf_info' => 'PDF',
        'document' => 'documento',
        'type' => 'tipo',
        'year' => 'año',
        'author' => 'investigador principal',
        'url' => 'URL',
        'journal' => 'revista',
        'publications' => 'publicaciones',
        'medics' => 'médicos',
        'photos' => 'fotos',
        'photos.*' => 'foto',
        'status' => 'estado',
        'observations' => 'comentario',
    ],
];
