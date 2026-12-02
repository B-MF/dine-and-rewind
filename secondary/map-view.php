<?php 
    require('connection.php');
    
    //Collect Businesses Data from Database
    $query = "SELECT * FROM businesses ORDER BY name ASC";
    $sql = mysqli_query($connection,$query);
    $row = mysqli_fetch_assoc($sql);
    $pageTitle = "Map View";

    require('header.php'); 
?>
<div id="map-page">
    <a href="locations.php" class="button" id="location-view-btn">List View</a>

    <?php require('map-svg.php');?>
</div>

<?php require('footer.php'); ?>