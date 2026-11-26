<?php 
    require('connection.php');

    //Collect Businesses Data
    $businessQuery = "SELECT * FROM businesses ORDER BY name ASC";
    $bsql = mysqli_query($connection,$businessQuery);
    
    if(isset($_COOKIE['logged_in'])){
        $uEmail = $_COOKIE['logged_in'];
        
        //Collect logged in user's data
        $userQuery = "SELECT first_name, stamps FROM users WHERE email = '$uEmail'"; //where the user id is the logged in user's id
        $usql = mysqli_query($connection,$userQuery);
        $urow = mysqli_fetch_assoc($usql);
    }
    $pageTitle = "Passport";
    require('header.php'); 

    //Login Access
    //Stamp Collection Progress
    //Contest Entry
?>
<div id="passport-card">  
    <h2><?php if(isset($_COOKIE['logged_in'])){print $urow['first_name']."'s";} else { print "Guest";}?> Passport</h2>
    
    <div id="passport-info">
        <div id="start">
            <h3>Date Started</h3>
            <p><?php 
                if(isset($urow['date_start'])){
                    print $urow['date_start'];
                } else {
                    print "Collect your first stamp to start";
                }
                ?></p>
        </div>
        <div id="end">
            <h3>Date Started</h3>
            <p><?php 
                if(isset($urow['date_end'])){
                    print $urow['date_end'];
                } else {
                    print "Collect all stamps to complete";
                }
                ?></p>
        </div>
        <div><img src="./assets/imgs/dineandrewindlogo.png" alt="Dine and Rewind Logo"></div>
    </div>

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
                            <td class="hidden">'.$brow['stamp'].'</td>
                            <td><a href="passcodes.php">Enter Secret Note</a></td>
                        </tr>
                    '; // OPTION: a. password form in notes column to reveal stamp | b. link to passcode entry
                }
            ?>
        </tbody>
    </table>
    
    <p id="farewell">Thank you, come again!</p>
</div>


<?php require('footer.php'); ?>