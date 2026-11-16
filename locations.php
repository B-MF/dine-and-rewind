<?php 
    require('connection.php');
    
    //Collect Businesses Data from Database
    $query = "SELECT * FROM businesses ORDER BY name ASC";
    $sql = mysqli_query($connection,$query);
    /* $row = mysqli_fetch_assoc($sql);
    print_r($row); */
    $pageTitle = "List View";

    require('header.php'); 
?>
<a href="map-view.php" class="button">Map View</a>
<ul>
    <?php 
        while($row = mysqli_fetch_assoc($sql)){
            print '<li><a href="business.php?id='.$row['business_id'].'">'.$row['name'].'</a></li>';
        }
    ?>
</ul>

<?php require('footer.php'); ?>