<?php

function handle_info_action() {
    $payload = get_info_data();
    render_info_page($payload);
}