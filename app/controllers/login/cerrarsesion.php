<?php

include ('../../config.php');

session_start();

if (isset($_SESSION['Sesión email'])) {
    session_destroy();
    header('Location: '.$URL.'/');
}