<html>
<head>
    <title>Student Registration</title>
</head>
<body>

    <h2>Student Registration Form</h2>

    <form method="post">
        Name:<input type="text" name="name" required><br><br>

        Age:<input type="number" name="age" required><br><br>

        Email:<input type="email" name="email" required><br><br>

        Course:
        <select name="course">
            <option>BCA</option>
            <option>BSc</option>
            <option>BCom</option>
        </select><br><br>

        <input type="submit" name="submit"value="Register">
    </form>

    <?php
    if(isset($_POST['submit'])) 
    {
        $name = htmlspecialchars($_POST['name']);
        $age = htmlspecialchars($_POST['age']);
        $email = htmlspecialchars($_POST['email']);
        $course = htmlspecialchars($_POST['course']);

        echo "<h3>Registration Successful!</h3>";
        echo "Name: $name <br>";
        echo "Age: $age <br>";
        echo "Email: $email <br>";
        echo "Course: $course";
    }
    ?>

</body>
</html>
