<html>
<form method = "post">
Enter Email:
<input type="text" name = "email">
<input type="submit" value = "check">
</form>

<?php
if(isset($_POST['email']))
{
$email = $_POST['email'];
if(filter_var($email,FILTER_VALIDATE_EMAIL)){
echo"<p>$email is a vaild email address</p>";
}
}
?>
</html>





