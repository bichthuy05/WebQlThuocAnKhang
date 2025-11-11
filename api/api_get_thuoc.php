<?php
include 'db.php';

$sql = "SELECT * FROM THUOC;
$result = $conn->query($sql);

$thuoc = [];
while($row = $result->fetch_assoc()) {
    $thuoc[] = $row;
}
echo json_encode($thuoc);
?>
