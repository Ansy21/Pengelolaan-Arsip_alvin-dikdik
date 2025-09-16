<?php
session_start();

// cek apakah sudah login
if (!isset($_SESSION['username'])) {
    header("Location: login.html");
    exit();
}
?>