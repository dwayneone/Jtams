<?php
declare(strict_types=1);

/**
 * Front controller: every request enters here as index.php?page=<name>.
 * 1. look up the route  2. check login + role  3. verify the CSRF token on POST  4. run the controller.
 */
require __DIR__ . '/../app/bootstrap.php';

$page = get('page', 'dashboard');
$routes = routes();

if (!preg_match('/^[a-z_]+$/', $page) || !isset($routes[$page])) {
    not_found('Page');
}
[$controllerClass, $roles] = $routes[$page];

try {
    if ($roles !== null) {                                   // protected page
        if (!user()) redirect('login');
        if (!in_array(user()['role'], $roles, true)) forbid(); // role check on the server, not just the menu
    }
    if (is_post() && !csrf_valid()) {
        http_response_code(400);
        view('errors/400');
        exit;
    }
    (new $controllerClass())->handle($page);
} catch (PDOException $ex) {
    // Log the technical detail; show the user a safe, understandable message.
    error_log($ex->getMessage());
    if (Database::pdo()->inTransaction()) Database::pdo()->rollBack();
    $msg = $ex->getCode() === '23000' ? 'That record conflicts with existing data (duplicate or still in use).' : 'A database error occurred. Please try again.';
    if (headers_sent()) exit;
    flash('error', $msg);
    $back = $_SERVER['HTTP_REFERER'] ?? '';
    $sameSite = $back !== '' && parse_url($back, PHP_URL_HOST) === ($_SERVER['HTTP_HOST'] ? parse_url('http://' . $_SERVER['HTTP_HOST'], PHP_URL_HOST) : null);
    header('Location: ' . ($sameSite ? $back : url('dashboard')), true, 303);
    exit;
}