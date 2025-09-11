<?php

$TEMPLATE_LOAD = __DIR__ . '/templates';


$APP_ROOT = '/lk.universalautomart';

// Get only the path from the full request URI, ignoring query strings
$REQUEST_URI = $_SERVER['REQUEST_URI'];
$parsed_url = parse_url($REQUEST_URI, PHP_URL_PATH);
$request = rtrim($parsed_url, '/');

// Check and serve appropriate pages based on the clean request URI
if ($request === $APP_ROOT) {
    require $TEMPLATE_LOAD . '/home.tpl.php';
} else if ($request === $APP_ROOT . '/about') {
    require $TEMPLATE_LOAD . '/about.tpl.php';
} else if ($request === $APP_ROOT . '/contact') {
    require $TEMPLATE_LOAD . '/contact.tpl.php';
} else if ($request === $APP_ROOT . '/service') {
    require $TEMPLATE_LOAD . '/service.tpl.php';
} else if ($request === $APP_ROOT . '/service-details') {
    require $TEMPLATE_LOAD . '/service-details.tpl.php';
} else if ($request === $APP_ROOT . '/services') {
    require $TEMPLATE_LOAD . '/services.tpl.php';
} else if ($request === $APP_ROOT . '/about') {
    require $TEMPLATE_LOAD . '/about.tpl.php';
} else {
    // Redirect to 404 page if no matching route is found
    header('Location: ' . $APP_ROOT . '/error-404');
}