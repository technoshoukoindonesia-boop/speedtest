<?php
header('Content-Type: application/json; charset=UTF-8');

echo json_encode([
    'processedString' => $_SERVER['REMOTE_ADDR'] ?? '',
    'rawIspInfo' => ''
]);
