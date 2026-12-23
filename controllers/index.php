<?php
<<<<<<< HEAD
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
=======
// Front controller of the CUSTOMER + DEALER MVC
// Example: index.php?c=dealer&a=add
session_start();
require __DIR__ . "/../../main/models/db.php";
require __DIR__ . "/../../main/controllers/helpers.php";
require __DIR__ . "/../../main/models/User.php";
require __DIR__ . "/../models/Listing.php";
require __DIR__ . "/../models/Booking.php";

define("VIEW_PATH", __DIR__ . "/../views/");

$allowed = ["customer", "dealer"];
$c = $_GET["c"] ?? "";
$a = $_GET["a"] ?? "index";

if (!in_array($c, $allowed, true)) {
    goToDashboard();   // send the user to his own dashboard
>>>>>>> 9e685686df172b5dde548a69ac2c7c0ef9bb7908
}

$class = ucfirst($c) . "Controller";
require __DIR__ . "/$class.php";
$controller = new $class($conn);

if (substr($a, 0, 2) == "__" || !is_callable([$controller, $a])) {
    $a = "index";
}
$controller->$a();
