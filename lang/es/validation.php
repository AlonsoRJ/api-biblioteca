<?php

return [
    'required' => 'El campo :attribute es obligatorio.',
    'string' => 'El campo :attribute debe ser una cadena de texto.',
    'numeric' => 'El campo :attribute debe ser numérico.',
    'integer' => 'El campo :attribute debe ser un número entero.',
    'decimal' => 'El campo :attribute debe tener entre :min y :max decimales.',
    'min' => [
        'numeric' => 'El campo :attribute debe ser igual o superior a :min.',
        'string' => 'El campo :attribute debe tener al menos :min caracteres.',
    ],
    'max' => [
        'numeric' => 'El campo :attribute no puede superar :max.',
        'string' => 'El campo :attribute no puede superar :max caracteres.',
    ],
    'attributes' => [
        'title' => 'título',
        'author' => 'autor',
        'description' => 'descripción',
        'price' => 'precio',
        'stock' => 'stock',
        'genre' => 'género',
        'name' => 'género',
    ],
];
