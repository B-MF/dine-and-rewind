<?php 
    require('connection.php');

    //Collect Businesses Data
    $businessQuery = "SELECT * FROM businesses ORDER BY name ASC";
    $bsql = mysqli_query($connection,$businessQuery);
    
    if(isset($_COOKIE['logged_in'])){
        //Collect logged in user's data
        $userQuery = "SELECT first_name, stamps FROM users WHERE user_id = "; //where the user id is the logged in user's id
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
    
    <table id="passport-info">
        <thead>
            <tr>
                <th>Started</th>
                <th>Completed</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <?php 
                if(isset($_COOKIE['logged_in'])){
                    print '
                        <th></th>
                        <th></th>
                        <th><img src="./assets/imgs/dineandrewindlogo.png" alt="Dine and Rewind Logo"></th>
                    ';
                
                } else {
                    print '
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th><img src="./assets/imgs/dineandrewindlogo.png" alt="Dine and Rewind Logo"></th>
                    ';
                }
                ?>
            </tr>
        </tbody>
    </table>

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
    
    <p>Thank you, come again!</p>
</div>


<?php require('footer.php'); ?>