
<?php

include './database_configration.php';
$sql = "SELECT * FROM `job` ";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
$output= array();
    while ($row = $result->fetch_assoc()) $output[] = $row;
echo '{"page":1,'.'"results":';
    print(json_encode($output, JSON_UNESCAPED_UNICODE));
    echo '}';
}