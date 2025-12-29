<?php
session_start();
$conn = mysqli_connect('localhost', 'root', '', 'arabic_sentence');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sentence = $_POST['sentence'] ?? '';
    $type = $_POST['type'] ?? 'unknown';
    $wheel_item_id = $_POST['wheel_item_id'] ?? 0;
    
    if (!empty($sentence)) {
        $sentence = mysqli_real_escape_string($conn, $sentence);
        
        $sql = "INSERT INTO sentences (arabic_sentence) VALUES ('$sentence')";
        
        if (mysqli_query($conn, $sql)) {
            echo "OK";
        } else {
            echo "Database error: " . mysqli_error($conn);
        }
    } else {
        echo "Empty sentence";
    }
} else {
    echo "Invalid request";
}
?>