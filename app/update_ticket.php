<?php

include 'db.php';
 
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = intval($_POST['id']);

    $status = $_POST['status'];
 
    $allowed = ['open', 'in_progress', 'closed'];
 
    if (!in_array($status, $allowed)) {

        die("Μη έγκυρη κατάσταση.");

    }
 
    $stmt = $conn->prepare("UPDATE tickets SET status = ? WHERE id = ?");

    $stmt->bind_param("si", $status, $id);
 
    if ($stmt->execute()) {

        header("Location: view_ticket.php?id=" . $id);

        exit();

    } else {

        echo "Σφάλμα ενημέρωσης.";

    }
 
    $stmt->close();

}

?>
 