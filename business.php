<?php 
    require('connection.php');
    
    $id = $_GET['id']; //Grab ID from URL
    $query = "SELECT * FROM businesses WHERE business_id=$id";
    $sql = mysqli_query($connection,$query);
    $row = mysqli_fetch_assoc($sql);

    $pageTitle = $row['name'];
    
    require('header.php');
?>

<img src="https://placeholder.com/400x300" alt="Location-hero placeholder">

<h2><?php print $row['name']?></h2>

<p><?php print $row['description']?></p>

<p><?php print $row['address'] ?></p>

<div class=specials-card>
    <p>Special Menu Item</p>
</div>

<a href="#" class="button">Visit <?php print $row['name']?>'s Menu</a>

<img src="https://placeholder.com/400x300" alt="google maps placeholder" id="map">



<?php 
    require('footer.php');
    /* header('Location: locations.php'); */
?>