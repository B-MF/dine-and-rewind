<?php 
    require('connection.php');
    $pageTitle = "D&R - Login";
    
    require('header.php'); 
?>
<a href="signup.php">Login | Sign Up</a>

<h2>Login</h2>
<form action="processor.php" method="post">
    <label for="email">Email:</label>
    <input type="text" name="email" id="email" required>

    <!-- <label for="password">Password:</label>
    <input type="password" name="password" id="password" required> -->

    <input type="submit" value="login" name="login">
</form>

<?php require('footer.php'); ?>