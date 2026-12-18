<?php

return [
    'name' => 'Laut Bercerita 2027',
    'date_range' => '14–20 Juni 2027',
    'location' => 'Pantai Tanjung Biru',
    'default_quota' => 100,

    'ticket_prefix' => 'LB27',

    'stream_seconds' => 25,

    'stream_interval_ms' => 1000,
    'schedules' => [
        'sunday-14-morning' => [
            'day' => 'Senin, 14 Juni 2027',
            'day_number' => 1,
            'time' => '08.00',
            'title' => 'Registrasi & sarapan pesisir',
        ],
        'sunday-14-evening' => [
            'day' => 'Senin, 14 Juni 2027',
            'day_number' => 1,
            'time' => '16.30',
            'title' => 'Sunset acoustic & cerita nelayan',
        ],
        'monday-15' => [
            'day' => 'Selasa, 15 Juni 2027',
            'day_number' => 2,
            'time' => '09.00',
            'title' => 'Workshop membaca arus laut',
        ],
        'tuesday-16' => [
            'day' => 'Rabu, 16 Juni 2027',
            'day_number' => 3,
            'time' => '10.00',
            'title' => 'Bincang: Menjaga laut dari rumah',
        ],
        'wednesday-17' => [
            'day' => 'Kamis, 17 Juni 2027',
            'day_number' => 4,
            'time' => '15.00',
            'title' => 'Jelajah mangrove & pesisir',
        ],
        'thursday-18' => [
            'day' => 'Jumat, 18 Juni 2027',
            'day_number' => 5,
            'time' => '19.00',
            'title' => 'Malam kuliner laut nusantara',
        ],
        'friday-19' => [
            'day' => 'Sabtu, 19 Juni 2027',
            'day_number' => 6,
            'time' => '16.00',
            'title' => 'Panggung musik bawah langit',
        ],
        'saturday-20-morning' => [
            'day' => 'Minggu, 20 Juni 2027',
            'day_number' => 7,
            'time' => '07.00',
            'title' => 'Beach clean-up bersama',
        ],
        'saturday-20-day' => [
            'day' => 'Minggu, 20 Juni 2027',
            'day_number' => 7,
            'time' => '10.00',
            'title' => 'Workshop fotografi bawah air',
        ],
        'saturday-20-closing' => [
            'day' => 'Minggu, 20 Juni 2027',
            'day_number' => 7,
            'time' => '17.00',
            'title' => 'Penutupan & pelepasan tukik',
        ],
    ],
];
