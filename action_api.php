<?php
// handler for API endpoint
function handle_api_action() {
    $resource = $_GET['resource'] ?? 'visits';
    $limit = isset($_GET['limit']) ? max(1, min(1000, intval($_GET['limit']))) : 100;
    $route = isset($_GET['filter_route']) ? trim($_GET['filter_route']) : null;
    $since = isset($_GET['since']) ? trim($_GET['since']) : null;

    switch ($resource) {
        case 'visits':
            $rows = fetch_visits($route, $since, $limit);
            render_json($rows);
            break;

        default:
            render_json(['error' => 'Unknown API resource'], 400);
            break;
    }
}
