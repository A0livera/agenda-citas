<?php

return [

    // Horario de atención por día de la semana (0 = domingo, 6 = sábado).
    // Cada día admite varios tramos; un día sin tramos está cerrado.
    'horario' => [
        0 => [],
        1 => [['09:00', '12:00'], ['13:00', '17:00']],
        2 => [['09:00', '12:00'], ['13:00', '17:00']],
        3 => [['09:00', '12:00'], ['13:00', '17:00']],
        4 => [['09:00', '12:00'], ['13:00', '17:00']],
        5 => [['09:00', '12:00'], ['13:00', '17:00']],
        6 => [['09:00', '12:00']],
    ],

    // Cada cuántos minutos puede empezar una cita.
    'intervalo_minutos' => (int) env('AGENDA_INTERVALO_MINUTOS', 30),

    // Con cuántas horas de margen, como mínimo, se puede reservar.
    'horas_minimas' => (int) env('AGENDA_HORAS_MINIMAS', 2),

    // Hasta cuántos días en el futuro se puede reservar.
    'dias_maximos' => (int) env('AGENDA_DIAS_MAXIMOS', 30),

    // WhatsApp que se ofrece en la portada, con el código del país y sin signos.
    // Vacío, no se muestra.
    'whatsapp' => env('AGENDA_WHATSAPP', '50497043826'),

    // Sitio público de prueba: carga datos ficticios y avisa a los visitantes.
    'demostracion' => (bool) env('AGENDA_DEMOSTRACION', false),

];
