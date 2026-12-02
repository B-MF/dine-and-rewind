<?php 
    require('connection.php');

    //Collect Businesses Data
    $businessQuery = "SELECT * FROM businesses ORDER BY name ASC";
    $bsql = mysqli_query($connection,$businessQuery);
    
    if(isset($_COOKIE['logged_in'])){
        $uEmail = $_COOKIE['logged_in'];
        
        //Collect logged in user's data
        $userQuery = "SELECT first_name, stamp1, stamp2, stamp3, stamp4, stamp5, stamp6, stamp7,stamp8,stamp9,stamp10 FROM users WHERE email = '$uEmail'"; //where the user id is the logged in user's id
        $usql = mysqli_query($connection,$userQuery);
        $urow = mysqli_fetch_assoc($usql);
    }
    $pageTitle = "Passport";
    require('header.php'); 

    //Login Access
    //Stamp Collection Progress
    //Contest Entry
?>
<div id="passport-page">  
    <h2><?php if(isset($_COOKIE['logged_in'])){print $urow['first_name']."'s";} 
                else { print "Guest";}?> Passport</h2>

    <table id="passport-locations">
        <thead>
            <tr>
                <th>Restaurant</th>
                <th>Stamp</th>
                <th>Notes</th>
            </tr>
        </thead>
        <tbody>
            <?php 
                while($brow = mysqli_fetch_assoc($bsql)){
                    print '
                        <tr>
                            <td>'.$brow['name'].'</td>
                            <td><img class="stamp" src="assets/imgs/'.$brow['stamp'].'">
                            </td>
                            <td><button class="button code-btn">Enter Code</button></td>
                        </tr>
                    '; // OPTION: a. password form in notes column to reveal stamp | b. link to passcode entry
                }
            ?>
        </tbody>
    </table>

    <dialog id="code-modal">
        <button id="close-Code">Close</button>
        <form action="passport.php" method="post">
            <label for="stamp-code">Enter Stamp Code:</label>
            <input type="text" name="stamp-code" id="stamp-code">

            <input type="submit" name="code-submit" value="Enter" class="button">
        </form>
    </dialog>
    
    <p id="farewell">Thank you, come again!</p>
</div>


<?php require('footer.php'); ?>