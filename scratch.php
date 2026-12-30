<?php
$user = \App\Models\User::first();
echo json_encode([
    'email' => $user->email,
    'username' => $user->username
]);
