<?php

function handle_home_action() {
    $name = isset($_GET['user_name']) ? $_GET['user_name'] : null;
    $payload = get_greeting_data($name);
    render_message_page($payload, 'home'); // Pass 'home' route
}