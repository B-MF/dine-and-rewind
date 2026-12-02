<?php 
    require('connection.php');
    $pageTitle = "D&R - Login";
    
    require('header.php'); 
?>
<div id="login-signup-page">
    <div id="toggle-box">
        <a href="login.php" class="login-signup-btn active">Login</a>
        <a href="signup.php" class="login-signup-btn">Sign Up</a>
    </div>

    <div class="container" id="login-signup-box">
        <h2>Welcome</h2>
        <p>Please enter your credentials</p>
        <form action="processor.php" method="post">
            <label for="email">Email:</label>
            <input type="text" name="email" id="email" required>

            <!-- <label for="password">Password:</label>
            <input type="password" name="password" id="password" required> -->

            <input type="submit" value="Login" name="login" class="button" id="login-btn">
        </form>
    </div>
</div>
<?php require('footer.php'); ?>