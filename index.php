<?php
// index.php

require_once 'domain.php';
require_once 'responder.php';

// 1. Identify the intent
$route = $_GET['route'] ?? 'home';

// 2. Load and execute the specific Action
switch ($route) {
    case 'goodbye':
        require_once 'action_goodbye.php';
        handle_goodbye_action();
        break;

    case 'info':
        require_once 'action_info.php';
        handle_info_action();
        break;

    case 'api':
        require_once 'action_api.php';
        handle_api_action();
        break;

    case 'home':
    default:
        require_once 'action_home.php';
        handle_home_action();
        break;
}