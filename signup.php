<?php include("connections.php"); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SignUp</title>
    <link rel="stylesheet" href="signup.css">

</head>
<body>
    <div class="container">
        <div class="title">
            Registration Form
        </div>
            <div class="form">
                <div class="input_field">
                    <label>First Name</label>
                    <input type="text" class="input" name="fname" required>
                </div>

                <div class="input_field">
                    <label>Last Name</label>
                    <input type="text" class="input" name="lname" required>
                </div>

                <div class="input_field">
                    <label>Password</label>
                    <input type="password" class="input" name="password" required>
                </div>

                <div class="input_field">
                    <label>Confirm Password</label>
                    <input type="password" class="input" name="conpassword" required>
                </div>

                <div class="input_field">
                    <label>Gender</label>
                    <div class="selectbox">
                    <select name="gender">
                        <option value="" disabled selected>Select Gender</option>
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                        <option value="other">Other</option>
                    </select>
                    </div>
                </div>
                
                <div class="input_field">
                    <label>Email</label>
                    <input type="email" class="input" name="email" required>
                </div>

                <div class="input_field">
                    <label>Phone</label>
                    <input type="number" class="input" name="phone" required>
                </div>

                <div class="input_field">
                    <label name="address">Address</label>
                    <textarea class="textarea"></textarea>
                </div>

                <div class="input_field terms">
                    <label class="check">
                        <input type="checkbox" required>
                        <span class="checkmark"></span>
                    </label>
                    <p>Agree to terms and Conditions</p>
                </div>
               
                <div class="input_field">
                    <input type="submit" value="Register" class="btn" name="register">
                </div>

                <div class="input_field">
                    <p>Already have an account? <a href="final-login.html">Login</a></p>
                </div>
            </div>
    </div>
    </div>
</body>
</html>



<!---------------PHP SCRIPTS---------------->
<?php
    if($_POST['register'])
    {
        $first_name = $_POST['fname'];
        $last_name = $_POST['lname'];
        $password = $_POST['password'];
        $confirm_Password = $_POST['conpassword'];
        $gender = $_POST['gender'];
        $email = $_POST['email'];
        $phone_number = $_POST['phone'];
        $address = $_POST['address'];

       $query = "insert into login_form values('$first_name','$last_name','$password','$confirm_Password','$gender','$email','$phone_number','$address')";

       $data = mysql_query($conn,$query); 

       if($data)
       {
            echo 'Data Insterted into database Successfully';
       }
       else
       {
            echo 'Failed to execute query';
       }
    }
?>