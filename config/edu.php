<?php

return [

    'auth' => [

        'password_min_length' => env('EDU_PASSWORD_MIN_LENGTH', 8),

        'throttle_max_attempts' => env('EDU_AUTH_THROTTLE_MAX_ATTEMPTS', 6),
        'throttle_decay_minutes' => env('EDU_AUTH_THROTTLE_DECAY_MINUTES', 1),
    ],

    'verification' => [

        'code_length' => env('EDU_VERIFICATION_CODE_LENGTH', 6),

        'code_expiration_minutes' => env('EDU_VERIFICATION_CODE_EXPIRATION_MINUTES', 3),
    ],

    'course' => [

        'per_page' => env('EDU_COURSES_PER_PAGE', 10),

        'cover_image_max_kb' => env('EDU_COVER_IMAGE_MAX_KB', 2048),

        'cover_image_mimes' => env('EDU_COVER_IMAGE_MIMES', 'jpeg,png,jpg'),
    ],

    'session' => [

        'attachment_max_kb' => env('EDU_ATTACHMENT_MAX_KB', 51200),

        'attachment_mimes' => env('EDU_ATTACHMENT_MIMES', 'mp4,pdf'),

        'students_per_page' => env('EDU_STUDENTS_PER_PAGE', 15),
    ],

];
