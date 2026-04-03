<?php
session_start();
include "config.php";

if(!isset($_SESSION['admin'])){
    header("Location: admin-login.php");
    exit;
}

/* FILE NAME */
$filename = "alerts-report-" . date("Y-m-d") . ".csv";

/* HEADERS FOR DOWNLOAD */
header("Content-Type: text/csv");
header("Content-Disposition: attachment; filename=$filename");

/* OPEN OUTPUT */
$output = fopen("php://output", "w");

/* COLUMN HEADINGS */
fputcsv($output, ['User Name', 'Alert', 'Severity', 'Date']);

/* FETCH DATA */
$query = mysqli_query($conn,"
SELECT alerts.*, users.name 
FROM alerts 
LEFT JOIN users ON users.id=alerts.user_id
ORDER BY alerts.id DESC
");

/* LOOP DATA */
while($row = mysqli_fetch_assoc($query)){

    $user = $row['name'] ? $row['name'] : 'Unknown';

    fputcsv($output, [
        $user,
        $row['alert_text'],
        ucfirst($row['severity']),
        date("d M Y", strtotime($row['created_at']))
    ]);
}

/* CLOSE FILE */
fclose($output);
exit;
?>