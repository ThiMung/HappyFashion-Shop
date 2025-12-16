<?php
    error_reporting(E_ALL ^ E_DEPRECATED);
    require_once 'model/connect.php';

    if (isset($_POST['sendcontact'])) 
    {
        $namect = $_POST['contact-name'];
        $emailct = $_POST['contact-email'];
        $subject = $_POST['contact-subject'];
        $contentct = $_POST['contact-content'];

        $sql = "INSERT INTO contacts(name, email, title, contents, created) VALUES(:name, :email, :title, :contents, now())";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':name', $namect);
        $stmt->bindValue(':email', $emailct);
        $stmt->bindValue(':title', $subject);
        $stmt->bindValue(':contents', $contentct);
        $result = $stmt->execute();
        
        if ($result) 
        {
            header("location:lienhe.php?cs=success");
        } 
        else 
        {
            header("location:lienhe.php?cf=failed");
        }
    }
?>