<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $phone = htmlspecialchars($_POST['phone']);
    $message = htmlspecialchars($_POST['message']);


    $to = "lucymukururo@gmail.com";
    $subject = "New Portfolio Contact Message";

    $body = "
    Name: $name
    Email: $email
    Phone: $phone

    Message:
    $message
    ";


    $headers = "From: $email";


    if(mail($to, $subject, $body, $headers)){

        echo "
        <script>
        alert('Message sent successfully!');
        window.location.href='index.html';
        </script>";

    }else{

        echo "
        <script>
        alert('Message failed. Try again.');
        window.history.back();
        </script>";

    }

}

?>