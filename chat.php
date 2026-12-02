<?php

require_once __DIR__ . '/bootstrap.php';

use App\Controllers\ChatController;

$input = json_decode(file_get_contents('php://input'), true) ?? [];
$action = $input['action'] ?? '';

(new ChatController())->handle($action, $input);
