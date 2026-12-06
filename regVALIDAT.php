<html>
<head>
    <title>Student Registration</title>

    <style>
        body 
        {
            font-family: Arial;background-color: lightblue;margin: 0;padding: 20px;
        }

        .container 
        {
            width: 400px;margin: 40px auto;padding: 25px;background-color: white;border-radius: 10px;box-shadow: 0 0 10px gray;
        }

        h2 
        {
            text-align: center;color: blue;
        }

        input, select 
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

        .result 
        {
            background-color: lightyellow;padding: 15px;margin-top: 20px;border-left: 5px solid green;border-radius: 5px;line-height: 2;
        }

        h3 
        {
            color: green;
        }

    </style>

</head>
<body>

    <div class="container">

        <h2>Student Registration Form</h2>

        <form method="post">

            Name:<input type="text" name="name" required>

            Age:<input type="number" name="age" required>

            Email:<input type="email" name="email" required>

            Course:
            <select name="course">
                <option>BCA</option>
                <option>BSc</option>
                <option>BCom</option>
            </select>

            <input type="submit" name="submit" value="Register">

        </form>

        <?php
        if(isset($_POST['submit']))
        {
            $name = htmlspecialchars($_POST['name']);
            $age = htmlspecialchars($_POST['age']);
            $email = htmlspecialchars($_POST['email']);
            $course = htmlspecialchars($_POST['course']);

            echo "<div class='result'>";

            echo "<h3>Registration Successful!</h3>";
            echo "Name: $name <br>";
            echo "Age: $age <br>";
            echo "Email: $email <br>";
            echo "Course: $course";

            echo "</div>";
        }
        ?>

    </div>

</body>
</html>
