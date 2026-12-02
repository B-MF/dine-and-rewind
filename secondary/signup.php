<?php 
    require('connection.php');
    $pageTitle = "D&R - Sign Up";
    
    require('header.php'); 
?>
<div id="login-signup-page">
    <div id="toggle-box">
        <a href="login.php" class="login-signup-btn">Login</a>
        <a href="signup.php" class="login-signup-btn active">Sign Up</a>
    </div>

    <div class="container" id="login-signup-box">
        <h2>Join Us</h2>
        <p>Sign up to get access to our digital passport!</p>
        <form action="processor.php" method="post">
            <label for="firstname">First Name:</label>
            <input type="text" name="firstname" id="firstname" required>

            <label for="lastname">Last Name:</label>
            <input type="text" name="lastname" id="lastname" required>
            
            <label for="email">Email:</label>
            <input type="text" name="email" id="email" required>

            <input type="submit" value="Sign Up" name="signup" class="button" id="signup-btn">
        </form>
    </div>
</div>

<?php require('footer.php'); ?>