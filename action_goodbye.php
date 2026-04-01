<?php

function handle_goodbye_action() {
    $name = isset($_GET['user_name']) ? $_GET['user_name'] : null;
    $payload = get_goodbye_data($name);
    render_message_page($payload, 'goodbye'); // Pass 'goodbye' route
}