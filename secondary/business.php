<?php 
    require('connection.php');
    
    $id = $_GET['id']; //Grab ID from URL
    $query = "SELECT * FROM businesses WHERE business_id=$id";
    $sql = mysqli_query($connection,$query);
    $row = mysqli_fetch_assoc($sql);

    $pageTitle = $row['name'];
    
    require('header.php');
?>
<div id="business-page">
    <img src="https://placeholder.com/400x300" alt="Location-hero placeholder" id="business-img">

    <h2><?php print $row['name']?></h2>
    <p><?php print $row['address'] ?></p>

    <h3>Gotta Try</h3>
    <p><?php print $row['gotta_try']?></p>
    
    <div id="foods-box">
        <div class=specials-card>
            <p>Special Menu Item</p>
        </div>
        <a href="<?php print $row['website'] ?>" class="button" target="_blank">Visit <?php print $row['name']?></a>
    </div>

    <h3>Interior Design</h3>
    <p><?php print $row['interior_design']?></p>

    <h3>Fun Facts</h3>
    <p><?php print $row['fun_facts']?></p>

    <!-- <img src="https://placeholder.com/400x300" alt="google maps placeholder" id="map"> -->
    
    <iframe src="<?php print $row['map']?>" width="400" height="300" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
</div>

<?php 
    require('footer.php');
    /* header('Location: locations.php'); */
?>