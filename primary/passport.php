<?php 
    require('connection.php');

    //Collect Businesses Data and User data from Database
    $query = "SELECT * FROM businesses ORDER BY name ASC";
    $sql = mysqli_query($connection,$query);

    $pageTitle = "Passport";
    require('header.php'); 

    //Login Access
    //Stamp Collection Progress
    //Contest Entry
?>
<h2>Guest's Passport</h2>
<p>Your Patronage is appreciated!</p>

<table id="passport-locations">
    <thead>
        <tr>
            <th>Locations</th>
            <th>Notes</th>
            <th>Stamps</th>
        </tr>
    </thead>
    <tbody>
        <?php 
            while($row = mysqli_fetch_assoc($sql)){
                print '
                <tr>'
                    '<td>'.$row[name].'</td>
                    <td>'..'</td>
                    <td>'..'</td>
                </tr>';
            }
        ?>
    </tbody>
</table>

<?php require('footer.php'); ?>