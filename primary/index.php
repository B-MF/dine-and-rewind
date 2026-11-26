<?php 
    require('connection.php');
    $pageTitle = "Home";
    require('header.php');

    //Create Specials Cards
    //Structure

?>

<section id="hero-section">
    <div id="hero-bg">
        <img src="https://placeholder.com/400x300" alt="vid placeholder" id="vid-placeholder">
        <!-- <video autoplay muted loop id="hero-vid">
            <source src="https://cdn.pixabay.com/video/2016/05/12/3152-166336023_large.mp4">
        </video> -->
    </div>
    <div id="hero-content">
        <h2>Discover Calgary</h2>
        <p>Explore vintage-inspired restaurants and bars and collect stamps along the way for a chance to win prizes!</p>
    </div>
</section>

<h2>Stamps and Prizes</h2>
<p>Collect stamps at each location and complete your passports to enter a chance to win a prize package!</p>

<section id="specials">
    <h2>D&R Specials</h2>
    <p>All participating businesses offer special Dine & Rewind exclusive menu items.</p>

    <div id="specials-container">
        <div class="specials-card">
            <h3>Location</h3>
            <p>Location's Special</p>
        </div>
        <div class="specials-card">
            <h3>Location</h3>
            <p>Location's Special</p>
        </div>
        <div class="specials-card">
            <h3>Location</h3>
            <p>Location's Special</p>
        </div>
        <div class="specials-card">
            <h3>Location</h3>
            <p>Location's Special</p>
        </div>
        <div class="specials-card">
            <h3>Location</h3>
            <p>Location's Special</p>
        </div>
    </div>
</section>

<section id="frequently-asked">
    <h2>Frequently Asked Questions</h2>

    <p class="bold">How do I create an account?</p>
    <p>Click on 'Account' in the navigation bar which will take you to a sign up/ login page.</p>

    <p class="bold">How do I add stamps to my digital passport?</p>
    <p>You need an account to add stamps to your passport. Once you have an account, each location on their business page or the passport has a button that prompts you for a secret passcode, provide the location's unique passcode and the stamp will be added to your account!</p>



</section>

<?php require('footer.php'); ?>