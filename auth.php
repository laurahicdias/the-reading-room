<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function exigirAdmin() {
    if (
        !isset($_SESSION["usuario_id"]) ||
        ($_SESSION["usuario_tipo"] ?? "") !== "admin"
    ) {
        header("Location: ../login.php");
        exit;
    }
}