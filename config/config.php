<?php
return [
    'db' => [
        'host' => getenv('DB_HOST') ?: '127.0.0.1',
        'port' => getenv('DB_PORT') ?: '5432',
        'name' => getenv('DB_NAME') ?: 'lakbay_flights',
        'user' => getenv('DB_USER') ?: 'postgres',
        'pass' => getenv('DB_PASS') ?: '',
    ],
    'timezone' => 'Asia/Manila',
    'cities'   => [
        'Alaminos', 'Angeles (Clark)', 'Bacolod (Silay)', 'Baler', 'Basco (Batanes)', 'Bislig',
        'Bohol (Tagbilaran/Panglao)', 'Boracay (Caticlan)', 'Boracay (Kalibo)', 'Butuan',
        'Cagayan de Oro (Laguindingan)', 'Calbayog', 'Calapan', 'Catarman', 'Cauayan',
        'Cebu (Mactan)', 'Clark', 'Coron (Busuanga)', 'Cotabato (Awang)', 'Davao',
        'Dipolog', 'Dumaguete', 'General Santos', 'Iloilo', 'Jolo', 'Laoag', 'Legazpi',
        'Manila (NAIA)', 'Masbate', 'Naga', 'Ormoc', 'Ozamiz', 'Pagadian', 'Puerto Princesa',
        'Roxas', 'San Jose (Mindoro)', 'Siargao (Sayak)', 'Surigao', 'Tacloban', 'Tagbilaran',
        'Tawi-Tawi (Bongao)', 'Tuguegarao', 'Virac', 'Zamboanga',
    ],
    'seats'    => [
        'rows' => 8,
        'cols' => ['A', 'B', 'C', 'D'],
        'max_per_booking' => 4,
        'business_rows' => 2, // rows 1..N are Business Class
    ],
];
