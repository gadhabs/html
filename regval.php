<html>
<head>
    <title>Form Validation</title>

    <style>
        body 
        {
          font-family: Arial;background-color: lightgreen;margin: 0;padding: 20px;
        }

        .container 
        {
          width: 400px;margin: 40px auto;padding: 25px;background-color: white;border-radius: 10px;box-shadow: 0 0 10px gray;
        }

        h2 
        {
          text-align: center;color: green;
        }

        input 
        {
          width: 100%;padding: 10px;margin-top: 8px;margin-bottom: 15px;border: 1px solid gray;border-radius: 5px;box-sizing: border-box;
        }

        input[type="submit"] 
        {
          background-color: green;color: white;border: none;font-size: 16px;cursor: pointer;
        }

        input[type="submit"]:hover 
        {
          background-color: darkgreen;
        }

        .error 
        {
          color: red;background-color: #ffe6e6;padding: 8px;margin-top: 5px;
        }

        .success 
        {
          color: green;background-color: lightgreen;padding: 12px;border-radius: 5px;margin-top: 15px;
        }

    </style>

</head>
<body>

    <div class="container">

        <h2>Registration Form</h2>

        <form method="post">

            Name:<input type="text" name="name"placeholder="Enter your name">
            Email:<input type="text" name="email"placeholder="Enter your email">
            Age:<input type="number" name="age"placeholder="Enter your age">
            Password:<input type="password" name="password"placeholder="Enter password">
            <input type="submit" name="submit"value="Register">

        </form>

        <?php
        if(isset($_POST['submit'])) 
        {

            $name = trim($_POST['name']);
            $email = trim($_POST['email']);
            $age = $_POST['age'];
            $password = $_POST['password'];
            $errors = [];

            if(empty($name)) 
            {
                $errors[] = "Name is required";
            }

            if(!filter_var($email, FILTER_VALIDATE_EMAIL)) 
            {
                $errors[] = "Invalid email";
            }

            if(!filter_var($age, FILTER_VALIDATE_INT) ||$age < 1 || $age > 120) 
            {
                $errors[] = "Enter a valid age";
            }

            if(strlen($password) < 6) 
            {
                $errors[] = "Password must contain 6 characters";
            }

            if(count($errors) > 0) 
            {
                foreach($errors as $error) 
                {
                    echo "<div class='error'>" .htmlspecialchars($error) ."</div>";
                }

            }

            else 
            {
                echo "<div class='success'>";
                echo "<h3>Registration Successful!</h3>";
                echo "Welcome " . htmlspecialchars($name);
                echo "</div>";
            }
        }
        ?>

    </div>

</body>
</html>
