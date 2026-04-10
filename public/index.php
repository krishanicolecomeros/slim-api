<?php

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../src/db.php';

use Slim\Factory\AppFactory;

$app = AppFactory::create();

/* IMPORTANT MIDDLEWARE */
$app->addRoutingMiddleware();
$app->addBodyParsingMiddleware();

/* =======================
   REGISTER
======================= */
$app->post('/api/register', function ($request, $response) {
    $data = $request->getParsedBody();
    $response->getBody()->write(json_encode(["message" => "User registered"]));
    return $response->withHeader('Content-Type', 'application/json');
});

/* =======================
   LOGIN
======================= */
$app->post('/api/login', function ($request, $response) {
    $response->getBody()->write(json_encode(["message" => "Login successful"]));
    return $response->withHeader('Content-Type', 'application/json');
});

/* =======================
   LOGOUT
======================= */
$app->post('/api/logout', function ($request, $response) {
    $response->getBody()->write(json_encode(["message" => "Logged out"]));
    return $response->withHeader('Content-Type', 'application/json');
});

/* =======================
   EMPLOYEE ROUTES
======================= */
$app->post('/api/employee', function ($request, $response) {

    $data = $request->getParsedBody();
    $db = getDB();

    $number = $data['number'];
    $first = $data['first_name'];
    $last = $data['last_name'];

    $sql = "INSERT INTO employees (number, first_name, last_name)
            VALUES ('$number', '$first', '$last')";

    if ($db->query($sql)) {
        $id = $db->insert_id;

        $response->getBody()->write(json_encode([
            "message" => "Added",
            "inserted_id" => $id
        ]));
    } else {
        $response->getBody()->write(json_encode([
            "error" => $db->error
        ]));
    }

    return $response->withHeader('Content-Type', 'application/json');
});

$app->get('/api/employee', function ($request, $response) {

    $db = getDB();

    // Show which DB you're actually connected to
    $dbName = $db->query("SELECT DATABASE() as db")->fetch_assoc();

    // Check table content
    $result = $db->query("SELECT * FROM employees");

    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }

    $response->getBody()->write(json_encode([
        "connected_database" => $dbName['db'],
        "rows_found" => count($data),
        "data" => $data
    ]));

    return $response->withHeader('Content-Type', 'application/json');
});

$app->get('/api/employee/{id}', function ($request, $response, $args) {
    $response->getBody()->write(json_encode([
        "id" => $args['id'],
        "number" => "EMP001",
        "first_name" => "Juan",
        "last_name" => "Dela Cruz"
    ]));
    return $response->withHeader('Content-Type', 'application/json');
});

$app->put('/api/employee', function ($request, $response) {

    $data = $request->getParsedBody();
    $db = getDB();

    $id = $data['id'];
    $number = $data['number'];
    $first = $data['first_name'];
    $last = $data['last_name'];

    $sql = "UPDATE employees 
            SET number='$number', first_name='$first', last_name='$last' 
            WHERE id=$id";

    $db->query($sql);

    $response->getBody()->write(json_encode(["message" => "Updated"]));

    return $response->withHeader('Content-Type', 'application/json');
});

$app->delete('/api/employee', function ($request, $response) {

    $data = $request->getParsedBody();
    $db = getDB();

    $id = $data['id'];

    $db->query("DELETE FROM employees WHERE id=$id");

    $response->getBody()->write(json_encode(["message" => "Deleted"]));

    return $response->withHeader('Content-Type', 'application/json');
});

$app->run();