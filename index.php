<?php
    require_once "Auth.php";
    require_once "c_programKerja.php";

    Auth::requireLogin();

    $controller = new c_programKerja();
    $controller->invoke();
?>