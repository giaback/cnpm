<?php

session_start();
require_once '../../config/database.php';
require_once '../../config/helpers.php';
check_login();

if (isset($_GET['id'])) {
    $_POST['action'] = 'delete';
    $_POST['id'] = $_GET['id'];
    include 'api.php';
} else {
    header("Location: index.php");
}
?>