<?php

require __DIR__ . '/../lib.php';

requirePost();
$data = readJsonBody();
$id = validateId($data);
$user = validateUser($data);

$result = changeUsers(function (array &$users) use ($id, $user): array {
    $index = findUserIndex($users, $id);
    if ($index === null) {
        return ['success' => false];
    }
    $users[$index]['name'] = $user['name'];
    $users[$index]['age'] = $user['age'];

    return ['success' => true, 'data' => $users[$index]];
});

if (!$result['success']) {
    respond(false, 'Foydalanuvçi topilmadi.', [], 404);
}
respond(true, 'Foydalanuvçi muvaffaqiyatli yangilandi.', ['data' => $result['data']]);
