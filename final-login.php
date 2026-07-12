<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Municipality CMS</title>

    <link rel="stylesheet" href="f-log.css">
    <title>Login & Registration</title>
</head>
<body>
    
    <form>
    <div class="center">
        <h1>Login</h1>
    <div class="form-group">
            <input type="text" name="username" class="textfield" placeholder="Username" required>
            <input type="password" name="password" class="textfield" placeholder="Password" required>

    <div class="forgetpass"><a href="#" class="frgpass" onclick="Message()">Forget Password?</a>
            <input type="submit" name="login" value="Login" class="btn" onclick="msg2()">

    <div class="signup">New Member? <a href="signup.html" class="link"> SignUp Here </a></div>     
    </div>               
       </div>
          </div>
            </form>

<!--------------- JAVA SCRIPT --------------->    

<script>

function Message()
{
    alert("Password Recovery Email Sent Successfully!");
}

function sg2()
{
    alert("Logged In Successfully!");
    window.location.href = "#";
}

</script>


</body>
</html>


<!--------------- PHP SCRIPT --------------->
<?php
    if($_post[''])