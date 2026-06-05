<?php

session_start();
require_once '../../config/database.php';
require_once '../../config/helpers.php';
check_login();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $_POST['action'] = 'edit';
    include 'api.php';
} else {
    header("Location: index.php");
}
?>