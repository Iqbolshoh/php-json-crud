<?php

require __DIR__ . '/../lib.php';

requirePost();
$id = validateId(readJsonBody());

$result = changeUsers(function (array &$users) use ($id): array {
    $index = findUserIndex($users, $id);
    if ($index === null) {
        return ['success' => false];
    }
    array_splice($users, $index, 1);

    return ['success' => true];
});

if (!$result['success']) {
    respond(false, 'Foydalanuvçi topilmadi.', [], 404);
}
respond(true, 'Foydalanuvçi muvaffaqiyatli öçirildi.');
