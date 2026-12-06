<?php
function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

function redirect($url)
{
    header("Location: " . $url);
    exit;
}

function flash($msg = null)
{
    if ($msg !== null) {
        $_SESSION["flash"] = $msg;
        return null;
    }
    $m = $_SESSION["flash"] ?? null;
    unset($_SESSION["flash"]);
    return $m;
}

function csrf_token()
{
    if (empty($_SESSION["csrf"])) {
        $_SESSION["csrf"] = bin2hex(random_bytes(32));
    }
    return $_SESSION["csrf"];
}

function csrf_valid()
{
    return isset($_POST["csrf_token"], $_SESSION["csrf"])
        && hash_equals($_SESSION["csrf"], $_POST["csrf_token"]);
}
