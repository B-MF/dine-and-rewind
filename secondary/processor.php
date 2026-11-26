<?php
    require('connection.php');

    if(isset($_POST['login'])){

        //Retrieve data matching user's email
        $userEmail = mysqli_real_escape_string($connection, $_POST['email']);
        $emailQuery = "SELECT * FROM users WHERE email = '$userEmail'";
        $sql = mysqli_query($connection,$emailQuery);
        $row = mysqli_fetch_assoc($sql);

        //if the email exists in the database...
        //if number of rows = 0 blank OR if the array is empty (fetch assoc)
        if(){

            //set logged in cookie
            setcookie("logged_in",true,strtotime("+7 days"));
        } else {
            header('Location: error.php?error=login');
        }

        print "Welcome".$row['first_name'];


    } else if (isset($_POST['signup'])){
        //Sanitize Inputs
        $first_name = mysqli_real_escape_string($connection, $_POST['firstname']);
        $last_name = mysqli_real_escape_string($connection, $_POST['lastname']);
        $email = mysqli_real_escape_string($connection, $_POST['email']);

        //Add users data to database
        $query = "INSERT INTO users (first_name, last_name, email)
        VALUES ('$first_name', '$last_name', '$email'";
        $sql = mysqli_query($connection, $query);
        
        //Confirmation
        print "You've been signed up";


    }
?>