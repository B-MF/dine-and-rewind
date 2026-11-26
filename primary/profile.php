<?php 
    require('connection.php');
    $pageTitle = "Profile";
    require('header.php');
    
    if(isset($_COOKIE['logged_in']) || isset($_POST['login'])){
        print `
            <h2>$row['first_name'] $row['last_name']</h2>
            <p>$row['email']</p>

        `;
    } else {
        header('Location: login.php');
    }

    

    //Redirect to login if not logged in
    //Template Structure
        //Accessibility
        //Edit Account
        //Delete Account
    //Populate based on logged in information
        //Name
        //Email
        //Phone
?>


<?php require('footer.php'); ?>