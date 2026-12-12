<?php

return [
    'nlp' => [
        'url' => env('NLP_SERVICE_URL', 'http://127.0.0.1:8001'),
        'timeout' => (float) env('NLP_TIMEOUT', 2.0),
        'threshold' => (float) env('NLP_CONFIDENCE_THRESHOLD', 0.55),
    ],
];
