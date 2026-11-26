<?php
  //BREAKDOWN
    //[] Redirect to login if not logged in
    //[] Page Structure
        //[] Account information
        //[] Edit Account
        //[] Accessibility options
        //[] Delete Account
        //[] Footer
    //[] Logged in database information template 

    require('connection.php');
    $pageTitle = " D&R - Profile";

    require('header.php');
    
    if(isset($_COOKIE['logged_in']) || isset($_POST['login'])){
        print `
            <div id="information-card">
                <h2>$row['first_name'] $row['last_name']</h2>
                <p>$row['email']</p>
            </div>
            <button id="edit_acc">Edit Account</button>
            <button id="delete_acc">Edit Account</button>
        `;
    } else {
        header('Location: login.php');
    }
?>


<?php require('footer.php'); ?>