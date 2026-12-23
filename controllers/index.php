<?php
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
}

$class = ucfirst($c) . "Controller";
require __DIR__ . "/$class.php";
$controller = new $class($conn);

if (substr($a, 0, 2) == "__" || !is_callable([$controller, $a])) {
    $a = "index";
}
$controller->$a();
