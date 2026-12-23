<?php
// Helper functions + URL constants. Used by BOTH MVCs.
// SCRIPT_NAME is like /autohub/main/controllers/index.php -> base is /autohub
$base = str_replace("\\", "/", dirname(dirname(dirname($_SERVER["SCRIPT_NAME"]))));
define("BASE_URL", rtrim($base, "/"));
define("MAIN_URL", BASE_URL . "/main/controllers/index.php");
define("SHOP_URL", BASE_URL . "/customer_dealer/controllers/index.php");
define("ASSET_URL", BASE_URL . "/main/views/public/");
define("MAIN_VIEWS", __DIR__ . "/../views/");

// Escape output (prevents XSS)
function e($value) {
    return htmlspecialchars($value ?? "", ENT_QUOTES, "UTF-8");
}

// Make a link. $mvc = "main" or "shop"
function url($mvc, $c, $a = "index", $extra = "") {
    $root = ($mvc == "shop") ? SHOP_URL : MAIN_URL;
    return $root . "?c=$c&a=$a" . $extra;
}

function redirect($mvc, $c, $a = "index", $extra = "") {
    header("Location: " . url($mvc, $c, $a, $extra));
    exit;
}

// Which dashboard belongs to the logged in user
function dashboardUrl() {
    $role = $_SESSION["user"]["role"] ?? "";
    if ($role == "Customer") return url("shop", "customer");
    if ($role == "Dealer")   return url("shop", "dealer");
    if ($role == "Mechanic") return url("main", "mechanic");
    if ($role == "Admin")    return url("main", "admin");
    return url("main", "auth", "login");
}

function goToDashboard() {
    header("Location: " . dashboardUrl());
    exit;
}

// Show a view inside header + footer (layout is in main/views/layout)
function render($view, $data = []) {
    extract($data);
    require MAIN_VIEWS . "layout/header.php";
    require VIEW_PATH . $view . ".php";
    require MAIN_VIEWS . "layout/footer.php";
}

// Only allow a logged in user with this role
function requireRole($role) {
    if (!isset($_SESSION["user"]) || $_SESSION["user"]["role"] !== $role) {
        $_SESSION["flash"] = "Please login as " . $role . " to open that page.";
        redirect("main", "auth", "login");
    }
}
