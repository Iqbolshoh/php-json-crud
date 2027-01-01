<?php

require __DIR__ . '/../lib.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    header('Allow: GET');
    respond(false, 'Faqat GET sörovi qabul qilinadi.', [], 405);
}

echo json_encode(readUsers(), JSON_UNESCAPED_UNICODE);
