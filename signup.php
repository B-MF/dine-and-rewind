<?php 
    require('connection.php');
    $pageTitle = "D&R - Sign Up";
    
    require('header.php'); 
?>

<a href="login.php">Login | Sign Up</a>

 <h2>Sign Up</h2>
 <form action="processor.php" method="post">
    <label for="firstname">First Name:</label>
    <input type="text" name="firstname" id="firstname" required>

    <label for="lastname">Last Name:</label>
    <input type="text" name="lastname" id="lastname" required>
    
    <label for="email">Email:</label>
    <input type="text" name="email" id="email" required>

    <input type="submit" value="signup" name="signup">
 </form>

<?php require('footer.php'); ?>