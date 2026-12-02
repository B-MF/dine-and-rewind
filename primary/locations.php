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
<div id="list-page">
    <a href="map-view.php" class="button" id="location-view-btn">Map View</a>
    
    <ul class="cardbox" id="locations-cardbox">
        <?php 
            while($row = mysqli_fetch_assoc($sql)){
                print '<li class="card">
                <a href="business.php?id='.$row['business_id'].'">
                    
                    <img src="https://placeholder.com/400x300" alt="placeholder img">

                    <p>'.$row['name'].'</p>
                </a></li>';
            }
        ?>
    </ul>
</div>

<?php require('footer.php'); ?>