<?php 
    require('connection.php');
    
    //Collect Businesses Data from Database
    $query = "SELECT * FROM businesses ORDER BY name ASC";
    $sql = mysqli_query($connection,$query);
    /* $row = mysqli_fetch_assoc($sql);
    print_r($row); */
    $pageTitle = "Map View";

    require('header.php'); 
?>
<a href="locations.php" class="button">List View

</a>

<?php 
require('map-svg.php');
require('footer.php'); 
?>