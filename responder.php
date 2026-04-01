<?php
// responder.php

function layout_start($title) {
    echo "<!DOCTYPE html><html><head><title>$title</title></head><body>";
    // FIX: Updated links to use index.php with the route parameter
    echo "<nav>
            <a href='index.php?route=home'>Home</a> | 
            <a href='index.php?route=goodbye'>Goodbye</a> | 
            <a href='index.php?route=info'>System Info</a>
          </nav><hr>";
}

function layout_end() {
    echo "</body></html>";
}

function render_json($data, $status = 200) {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_PRETTY_PRINT);
    exit;
}

function render_message_page($data, $current_route = 'home') {
    layout_start("Message");
    echo "<h1>" . $data['message'] . "</h1>";
    // FIX: Added hidden input to maintain the route during GET submission
    echo '<form method="GET">
            <input type="hidden" name="route" value="' . htmlspecialchars($current_route) . '">
            <input type="text" name="user_name" placeholder="Name">
            <button>Submit</button>
          </form>';
    layout_end();
}

function render_info_page($data) {
    layout_start("System Info");
    echo "<h1>System Status</h1>";
    echo "<ul><li>PHP: " . $data['php_version'] . "</li>";
    echo "<li>Time: " . $data['server_time'] . "</li></ul>";

    if (!empty($data['recent_visits'])) {
        echo "<h2>Recent Visits</h2>";
        echo "<table border='1' cellpadding='4'><tr><th>Route</th><th>Name</th><th>When</th></tr>";
        foreach ($data['recent_visits'] as $visit) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($visit['route']) . "</td>";
            echo "<td>" . htmlspecialchars($visit['name'] ?? '—') . "</td>";
            echo "<td>" . htmlspecialchars($visit['created_at']) . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }

    layout_end();
}