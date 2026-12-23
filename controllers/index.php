<?php
// Front controller of the MAIN MVC (home, login, register, vehicles, mechanic, admin)
// Example: index.php?c=vehicle&a=details&id=1
session_start();
require __DIR__ . "/../models/db.php";
require __DIR__ . "/helpers.php";
require __DIR__ . "/../models/User.php";
require __DIR__ . "/../models/Vehicle.php";
require __DIR__ . "/../models/ServiceRequest.php";

define("VIEW_PATH", __DIR__ . "/../views/");

$allowed = ["home", "auth", "vehicle", "mechanic", "admin"];
$c = $_GET["c"] ?? "home";
$a = $_GET["a"] ?? "index";

if (!in_array($c, $allowed, true)) {
    $c = "home";
}

$class = ucfirst($c) . "Controller";
require __DIR__ . "/$class.php";
$controller = new $class($conn);

if (substr($a, 0, 2) == "__" || !is_callable([$controller, $a])) {
    $a = "index";
}
$controller->$a();
