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
        <div id="profile-page">
            <div id="information-card">
                <h2><?php print $urow['first_name']. $urow['last_name']; ?></h2>
                <p><?php print $urow['email']; ?></p>
                <button id="edit-acc" class="button">Edit Icon</button>
            </div>

            
            <dialog id="delete-modal">
                <h3>Are you sure?</h3>
                <p>All of your progress will be deleted</p>
                <button class="button" id="close-delete">Cancel</button>
                <button class="button" id="delete-confirm">Delete</button>
            </dialog>

            <form action="processor.php" method="post">
                <input type="submit" name="logout" value="Logout" id="logout" class="button">
            </form>

            <button id="delete-acc" class="button">Delete Account</button>
        </div>
<?php } ?>



<?php require('footer.php'); ?>