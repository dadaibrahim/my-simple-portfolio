<?php
if($_POST) {
    $to = "sdi.dadaibrahim.mj@example.com";
    $subject = "New message from your portfolio website";
    $body = "Name: " . $_POST['name'] . "\n";
    $body .= "Email: " . $_POST['email'] . "\n";
    $body .= "Message: " . $_POST['message'] . "\n";
    mail($to, $subject, $body);
    echo "Message sent!";
}
?>
