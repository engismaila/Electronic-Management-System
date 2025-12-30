<?php
// Set upload directory
$upload_dir = "../assets/images/";

$image_name = null;

// ✅ Move uploaded file but do NOT modify $_POST
if (!empty($_FILES)) {
    foreach ($_FILES as $file_key => $file) {
        if ($file['error'] == UPLOAD_ERR_OK) {
            $image_name = basename($file['name']);
            $image_path = $upload_dir . $image_name;
            if (!move_uploaded_file($file['tmp_name'], $image_path)) {
                echo "Failed to upload file: " . $file['name'];
                exit;
            }
        }
    }
}

// ✅ Prepare SQL query
$tiro = count($_POST);
$i = 1;
$sql = "call ";

foreach ($_POST as $key => $value) {
    if ($i == 1) {
        $sql .= "$value(";
    } elseif ($i == $tiro) {
        $sql .= "'$value')";
    } else {
        $sql .= "'$value',";
    }
    $i++;
}

// ✅ Execute SQL query
include("codes.php");
$co = new Codes();
echo $sql; // Debugging
$co->setSQL($sql); // Run the query
?>