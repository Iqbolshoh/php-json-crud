<?php

header('Content-Type: application/json; charset=utf-8');

$data = json_decode(file_get_contents('php://input'), true);

if (isset($data['id']) && isset($data['name']) && isset($data['age'])) {

    if (empty($data['id']) || empty($data['name']) || empty($data['age'])) {
        echo json_encode([
            'success' => false,
            'message' => 'ID, Ism va Yoş maydonlari töldirilişi şart.'
        ]);
        exit;
    }

    $id = $data['id'];
    $name = $data['name'];
    $age = $data['age'];

    if (!is_numeric($id)) {
        echo json_encode([
            'success' => false,
            'message' => 'ID raqam bölişi kerak.'
        ]);
        exit;
    }

    if (!is_string($name)) {
        echo json_encode([
            'success' => false,
            'message' => 'Ism matn bölişi kerak.'
        ]);
        exit;
    }

    if (is_numeric($age)) {
        if ($age < 0 || $age > 120) {
            echo json_encode([
                'success' => false,
                'message' => 'Yoş 0 dan 120 gaça bölişi kerak.'
            ]);
            exit;
        }
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Yoş raqam bölişi kerak.'
        ]);
        exit;
    }

    $allUsers = [];
    if (file_exists('../data/users.json') && filesize('../data/users.json') > 0) {
        $allUsers = json_decode(file_get_contents('../data/users.json'), true);
    }

    foreach($allUsers as $key => $user) {
        if ($user['id'] == $id) {
            $allUsers[$key]['name'] = $name;
            $allUsers[$key]['age'] = $age;
            break;
        }
    }

    file_put_contents('../data/users.json', json_encode($allUsers, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    echo json_encode([
        'success' => true,
        'message' => 'Foydalanuvçi muvaffaqiyatli yangilandi.',
        'data' => [
            'id' => $id,
            'name' => $name,
            'age' => $age
        ]
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Notöğri sörov yuborildi.'
    ]);
    exit;
}