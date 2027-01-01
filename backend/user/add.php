<?php

require __DIR__ . '/../lib.php';

requirePost();
$user = validateUser(readJsonBody());

$result = changeUsers(function (array &$users) use ($user): array {
    // The server picks the id, so two users can never share one.
    $maxId = 0;
    foreach ($users as $existing) {
        $maxId = max($maxId, (int) ($existing['id'] ?? 0));
    }
    $user = ['id' => $maxId + 1] + $user;
    $users[] = $user;

    return ['success' => true, 'message' => 'Foydalanuvçi muvaffaqiyatli qöşildi.', 'data' => $user];
});

respond(true, $result['message'], ['data' => $result['data']], 201);
