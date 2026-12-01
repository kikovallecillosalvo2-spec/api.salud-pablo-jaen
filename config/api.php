<?php

return [
    // Horas de validez de cada token emitido en el login (0 = sin caducidad).
    'token_horas' => (int) env('API_TOKEN_HORAS', 24),
];
