<?php
session_start();

// ===== ROOMS functions (unchanged) =====
function getRooms() {
    $json = file_get_contents('rooms.json');
    return json_decode($json, true);
}
function saveRooms($rooms) {
    file_put_contents('rooms.json', json_encode($rooms, JSON_PRETTY_PRINT));
}

// ===== USERS functions (NEW) =====
function getUsers() {
    if (!file_exists('users.json')) {
        return []; // start with empty array
    }
    $json = file_get_contents('users.json');
    return json_decode($json, true) ?: [];
}

function saveUsers($users) {
    file_put_contents('users.json', json_encode($users, JSON_PRETTY_PRINT));
}

function findUserByEmail($email) {
    $users = getUsers();
    foreach ($users as $user) {
        if ($user['email'] === $email) {
            return $user;
        }
    }
    return null;
}

function createUser($name, $email, $hashedPassword) {
    $users = getUsers();
    $newId = count($users) > 0 ? max(array_column($users, 'id')) + 1 : 1;
    $users[] = [
        'id' => $newId,
        'name' => $name,
        'email' => $email,
        'password' => $hashedPassword,
        'created_at' => date('Y-m-d H:i:s')
    ];
    saveUsers($users);
    return $newId;
}

// ===== Session security (unchanged) =====
function secureSession() {
    if (!isset($_SESSION['initiated'])) {
        session_regenerate_id(true);
        $_SESSION['initiated'] = true;
    }
}

function generateCsrfToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCsrfToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}
?>