<?php
class AuthController {
    private $conn;
    function __construct($conn) { $this->conn = $conn; }

    function index() { $this->login(); }

    function login() {
        $error = "";
        $email = "";

        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $email = trim($_POST["email"] ?? "");
            $password = $_POST["password"] ?? "";

            $userModel = new User($this->conn);
            $user = $userModel->findByEmail($email);

            if ($user && password_verify($password, $user["password_hash"])) {
                session_regenerate_id(true);
                $_SESSION["user"] = [
                    "id" => $user["id"],
                    "name" => $user["full_name"],
                    "role" => $user["role"]
                ];
                goToDashboard();
            }
            $error = "Wrong email or password.";
        }
        render("login", ["error" => $error, "email" => $email]);
    }

    function register() {
        $errors = [];
        $old = ["fullname" => "", "email" => "", "phone" => "", "role" => ""];

        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $name = trim($_POST["fullname"] ?? "");
            $email = trim($_POST["email"] ?? "");
            $phone = trim($_POST["phone"] ?? "");
            $password = $_POST["password"] ?? "";
            $confirm = $_POST["confirmPassword"] ?? "";
            $role = $_POST["role"] ?? "";
            $old = ["fullname" => $name, "email" => $email, "phone" => $phone, "role" => $role];

            if ($name === "") {
                $errors["fullname"] = "Full name is required.";
            } elseif (strlen($name) < 3 || strlen($name) > 50) {
                $errors["fullname"] = "Name must be 3 to 50 characters.";
            } elseif (!preg_match("/^[a-zA-Z .'-]+$/", $name)) {
                $errors["fullname"] = "Only letters, spaces, dot, apostrophe and hyphen are allowed.";
            }

            if ($email === "") {
                $errors["email"] = "Email is required.";
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors["email"] = "Invalid email format.";
            }

            if ($phone === "") {
                $errors["phone"] = "Phone number is required.";
            } elseif (!preg_match("/^01[3-9][0-9]{8}$/", $phone)) {
                $errors["phone"] = "Phone must be 11 digits and start with 013 to 019.";
            }

            if (strlen($password) < 6) {
                $errors["password"] = "Password must be at least 6 characters.";
            } elseif (!preg_match("/[A-Z]/", $password)) {
                $errors["password"] = "Password needs at least one capital letter.";
            } elseif (!preg_match("/[a-z]/", $password)) {
                $errors["password"] = "Password needs at least one small letter.";
            } elseif (!preg_match("/[0-9]/", $password)) {
                $errors["password"] = "Password needs at least one number.";
            } elseif (!preg_match("/[^A-Za-z0-9]/", $password)) {
                $errors["password"] = "Password needs at least one special character.";
            }

            if ($password !== $confirm) {
                $errors["confirmPassword"] = "Passwords do not match.";
            }

            // whitelist: Admin can not be created from the public form
            if (!in_array($role, ["Customer", "Dealer", "Mechanic"], true)) {
                $errors["role"] = "Please select a valid user type.";
            }

            $userModel = new User($this->conn);

            // duplicate email check
            if (!isset($errors["email"]) && $userModel->findByEmail($email)) {
                $errors["email"] = "This email is already registered.";
            }

            if (empty($errors)) {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $userModel->create($name, $email, $phone, $hash, $role);
                $_SESSION["flash"] = "Registration successful! Please login.";
                redirect("main", "auth", "login");
            }
        }
        render("register", ["errors" => $errors, "old" => $old]);
    }

    function logout() {
        session_unset();
        session_destroy();
        redirect("main", "auth", "login");
        exit;
    }
}
