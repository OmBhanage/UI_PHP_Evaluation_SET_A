<?php
include 'db.php';
session_start();

if (!isset($_SESSION['email'])) {
    header('Location: Login.php');
    exit;
}

if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
    header('Location: Dashboard.php');
    exit;
}

$id = (int) $_GET['id'];
$sql = $conn->prepare("delete from plants where id=?");
$sql->bind_param('i', $id);

if ($sql->execute()) {
    header('Location: Dashboard.php');
    exit;
}
$sql->close();
?>