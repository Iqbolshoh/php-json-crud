<?php

// Shared helpers for the user endpoints: JSON responses, locked file access and validation.

header('Content-Type: application/json; charset=utf-8');

const USERS_FILE = __DIR__ . '/data/users.json';

function respond(bool $success, string $message, array $extra = [], int $status = 200): void
{
    http_response_code($status);
    echo json_encode(['success' => $success, 'message' => $message] + $extra, JSON_UNESCAPED_UNICODE);
    exit;
}

function requirePost(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Allow: POST');
        respond(false, 'Faqat POST sörovi qabul qilinadi.', [], 405);
    }
}

function readJsonBody(): array
{
    $data = json_decode(file_get_contents('php://input'), true);
    if (!is_array($data)) {
        respond(false, 'Notöğri sörov yuborildi.', [], 400);
    }
    return $data;
}

/** Reads every user as a list (never an object with numeric keys). */
function readUsers(): array
{
    if (!is_file(USERS_FILE)) {
        return [];
    }
    $handle = fopen(USERS_FILE, 'r');
    if ($handle === false) {
        respond(false, 'Maʼlumotlarni öqib bölmadi.', [], 500);
    }
    flock($handle, LOCK_SH);
    $content = stream_get_contents($handle);
    flock($handle, LOCK_UN);
    fclose($handle);

    $users = json_decode($content, true);
    return is_array($users) ? array_values($users) : [];
}

/**
 * Runs a read-modify-write on the users file under one exclusive lock,
 * so two requests at the same time cannot overwrite each other.
 * $change receives the user list by reference and returns the response payload.
 */
function changeUsers(callable $change): array
{
    $handle = fopen(USERS_FILE, 'c+');
    if ($handle === false) {
        respond(false, 'Maʼlumotlarni saqlab bölmadi.', [], 500);
    }
    flock($handle, LOCK_EX);
    $users = json_decode(stream_get_contents($handle), true);
    $users = is_array($users) ? array_values($users) : [];

    $result = $change($users);

    if ($result['success']) {
        // array_values keeps the file a JSON list even after a user is removed.
        $json = json_encode(array_values($users), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        ftruncate($handle, 0);
        rewind($handle);
        fwrite($handle, $json);
        fflush($handle);
    }
    flock($handle, LOCK_UN);
    fclose($handle);

    return $result;
}

function findUserIndex(array $users, int $id): ?int
{
    foreach ($users as $index => $user) {
        if ((int) ($user['id'] ?? 0) === $id) {
            return $index;
        }
    }
    return null;
}

/** Returns the id as an integer or stops with a 422 error. */
function validateId(array $data): int
{
    $id = $data['id'] ?? null;
    if ($id === null || $id === '') {
        respond(false, 'ID maydoni töldirilişi şart.', [], 422);
    }
    if (!is_numeric($id) || (int) $id != $id || (int) $id <= 0) {
        respond(false, 'ID musbat butun son bölişi kerak.', [], 422);
    }
    return (int) $id;
}

/** Returns ['name', 'age'] with a trimmed name and an integer age, or stops with a 422 error. */
function validateUser(array $data): array
{
    $name = $data['name'] ?? null;
    $age = $data['age'] ?? null;

    if (!is_string($name) || trim($name) === '' || $age === null || $age === '') {
        respond(false, 'Ism va Yoş maydonlari töldirilişi şart.', [], 422);
    }
    $name = trim($name);
    if (!preg_match('/^.{1,100}$/us', $name)) {
        respond(false, 'Ism 100 belgidan oşmasligi kerak.', [], 422);
    }
    if (!is_numeric($age) || (int) $age != $age) {
        respond(false, 'Yoş butun son bölişi kerak.', [], 422);
    }
    $age = (int) $age;
    if ($age < 0 || $age > 120) {
        respond(false, 'Yoş 0 dan 120 gaça bölişi kerak.', [], 422);
    }

    return ['name' => $name, 'age' => $age];
}
