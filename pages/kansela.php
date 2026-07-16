<?php
$id = $_GET['id'];
$query = "DELETE FROM tbl_order WHERE produtu_id='$id' AND status_order='Process';";
$sql = mysqli_query($conn, $query);
echo '<script>document.location.href="?p=order&id='. $id .'";</script>';