<?php
// domain.php

require_once __DIR__ . '/db.php';

function get_greeting_data($name = null) {
    $subject = ($name && trim($name) !== '') ? trim($name) : 'World';
    record_visit('home', ($subject !== 'World' ? $subject : null));
    return ['message' => "Hello, " . htmlspecialchars($subject) . "!"];
}

function get_goodbye_data($name = null) {
    $subject = ($name && trim($name) !== '') ? trim($name) : 'Friend';
    record_visit('goodbye', ($subject !== 'Friend' ? $subject : null));
    return ['message' => "See you later, " . htmlspecialchars($subject) . "."];
}

function get_info_data() {
    record_visit('info', null);
    return [
        'php_version' => phpversion(),
        'server_time' => date('H:i:s'),
        'recent_visits' => get_recent_visits(10),
    ];
}

function record_visit($route, $name = null) {
    insert_visit_record($route, $name);
}

function get_recent_visits($limit = 10) {
    return fetch_recent_visits($limit);
}