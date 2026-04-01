<?php
// db.php

function get_db_connection() {
    static $pdo;

    if ($pdo !== null) {
        return $pdo;
    }

    $path = __DIR__ . '/data.sqlite';
    $pdo = new PDO('sqlite:' . $path);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    initialize_database($pdo);

    return $pdo;
}

function initialize_database(PDO $db) {
    $db->exec(
        'CREATE TABLE IF NOT EXISTS visits (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            route TEXT NOT NULL,
            name TEXT,
            created_at TEXT NOT NULL
        )'
    );
}

function insert_visit_record($route, $name = null) {
    $db = get_db_connection();
    $statement = $db->prepare(
        'INSERT INTO visits (route, name, created_at) VALUES (:route, :name, :created_at)'
    );
    $statement->execute([
        ':route' => $route,
        ':name' => $name,
        ':created_at' => date('Y-m-d H:i:s'),
    ]);
}

function fetch_recent_visits($limit = 10) {
    $db = get_db_connection();
    $statement = $db->prepare(
        'SELECT route, name, created_at FROM visits ORDER BY id DESC LIMIT :limit'
    );
    $statement->bindValue(':limit', (int) $limit, PDO::PARAM_INT);
    $statement->execute();
    return $statement->fetchAll();
}

function fetch_visits($route = null, $since = null, $limit = 100) {
    $db = get_db_connection();
    $sql = 'SELECT id, route, name, created_at FROM visits';
    $clauses = [];
    $params = [];

    if ($route !== null && trim($route) !== '') {
        $clauses[] = 'route = :route';
        $params[':route'] = $route;
    }

    if ($since !== null && trim($since) !== '') {
        $clauses[] = 'created_at >= :since';
        $params[':since'] = $since;
    }

    if (!empty($clauses)) {
        $sql .= ' WHERE ' . implode(' AND ', $clauses);
    }

    $sql .= ' ORDER BY id DESC LIMIT :limit';
    $statement = $db->prepare($sql);

    foreach ($params as $key => $value) {
        $statement->bindValue($key, $value, PDO::PARAM_STR);
    }

    $statement->bindValue(':limit', (int) $limit, PDO::PARAM_INT);
    $statement->execute();

    return $statement->fetchAll();
}
