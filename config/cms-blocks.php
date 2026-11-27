<?php

return [
    /*
    | Tipos del paquete que este proyecto no ofrece en el panel de "agregar bloque".
    | Los bloques ya guardados de esos tipos siguen renderizando.
    */
    'disabled' => [],

    /*
    | Componente Livewire que muestra el bloque "Formulario de contacto".
    | null = el bloque muestra solo el título y los datos de contacto.
    */
    'contact_form_component' => 'contact-form',

    /*
    | Datos que muestra "Formulario de contacto" si el bloque no tiene los suyos.
    | Un proyecto puede completarlos desde sus ajustes en el AppServiceProvider.
    */
    'contact' => [
        'email' => null,
        'phone' => null,
    ],
];
