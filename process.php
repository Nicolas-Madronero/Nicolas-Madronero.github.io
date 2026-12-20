<?php
    $nameErr = $emailErr = "";
    $name = $email = "";
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if (empty($_POST["user_email"])) {
            $emailErr = "Email is required";
        } else {
            $email = test_input($_POST["user_email"]);
        }
    }

?>