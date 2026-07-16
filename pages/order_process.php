<?php
$id = $_GET['id'];
$date = date('Y-m-d');
$query = "INSERT INTO tbl_order VALUES (NULL, '', '$date', '$id', '0', 'Process');";
$sql = mysqli_query($conn, $query);
echo '<script>document.location.href="?p=transaksaun";</script>';