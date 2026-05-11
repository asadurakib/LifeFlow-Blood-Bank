<?php
require_once '../includes/config.php';
requireLogin('admin', 'login.php');
if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    mysqli_query($conn, "UPDATE emergency_alerts SET is_active=0 WHERE id=$id");
}
redirect('dashboard.php');
?>
