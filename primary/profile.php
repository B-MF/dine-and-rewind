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
    
    if(isset($_COOKIE['logged_in']) || isset($_POST['login'])){
        $uEmail = $_COOKIE['logged_in'];
        
        //Collect logged in user's data
        $userQuery = "SELECT * FROM users WHERE email = '$uEmail'";
        $usql = mysqli_query($connection,$userQuery);
        $urow = mysqli_fetch_assoc($usql);

    } else {
        header('Location: login.php');
    }

    require('header.php');

    if(isset($_COOKIE['logged_in']) || isset($_POST['login'])){?>

            <div id="information-card">
                <h2><?php print $urow['first_name']. $urow['last_name']; ?></h2>
                <p><?php print $urow['email']; ?></p>
            </div>
            <button id="edit_acc">Edit Account</button>
            <button id="delete_acc">Delete Account</button>
            <form action="processor.php" method="post">
                <input type="submit" name="logout" value="Logout">
            </form>

<?php } ?>



<?php require('footer.php'); ?>