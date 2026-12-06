<?php
session_start();

if(!isset($_SESSION['books'])) 
{
    $_SESSION['books'] = [];
}

$msg = "";

if(isset($_POST['register'])) 
{
    $id = $_POST['id'];

    if(isset($_SESSION['books'][$id])) 
    {
        $msg = "Book ID already exists!";
    } 

    else 
    {
        $_SESSION['books'][$id] = ["name" => $_POST['name'],"author" => $_POST['author']];
        $msg = "Book Registered Successfully!";
     }
}

if(isset($_POST['search'])) 
{
    $id = $_POST['id'];

    if(isset($_SESSION['books'][$id])) 
    {
        $msg = "Book Found: " .htmlspecialchars($_SESSION['books'][$id]['name']) ." | Author: " .htmlspecialchars($_SESSION['books'][$id]['author']);
    } 

    else 
    {
        $msg = "Book Not Found!";
    }
}

if(isset($_POST['update'])) 
{
    $id = $_POST['id'];

    if(isset($_SESSION['books'][$id])) 
    {
        $_SESSION['books'][$id] = ["name" => $_POST['name'],"author" => $_POST['author']];
        $msg = "Book Updated Successfully!";
    } 

    else 
    {
        $msg = "Book Not Found!";
    }
}
?>

<html>
<head>
    <title>Book Management</title>

    <style>
        body 
        {
            font-family: Arial;background-color: lightpink;margin: 0;padding: 20px;
        }

        .container 
        {
            width: 450px;margin: 40px auto;padding: 25px;background-color: white;border-radius: 10px;box-shadow: 0 0 10px gray;
        }

        h2 
        {
            text-align: center;color: darkred;
        }

        input 
        {
            width: 100%;padding: 10px;margin-top: 8px;margin-bottom: 15px;border: 1px solid gray;border-radius: 5px;box-sizing: border-box;
        }

        button 
        {
            padding: 10px;width: 32%;color: white;border: none;border-radius: 5px;cursor: pointer;
        }

        .register 
        {
            background-color: green;
        }

        .search 
        {
            background-color: blue;
        }

        .update 
        {
            background-color: orange;
        }

        .message 
        {
            background-color: lightyellow;color: darkgreen;padding: 12px;margin-top: 15px;border-left: 5px solid green;border-radius: 5px;
        }

        .books 
        {
            background-color: #e6f2ff;padding: 12px;margin-top: 10px;border-radius: 5px;line-height: 2;
        }

    </style>

</head>
<body>

    <div class="container">
        <h2>Book Management System</h2>

        <form method="post">

            Book ID:<input type="text" name="id" required>
            Book Name:<input type="text" name="name">
            Author:<input type="text" name="author">
            <button class="register" name="register">Register</button>
            <button class="search" name="search">Search</button>
            <button class="update" name="update">Update</button>

        </form>

        <div class="message">
            <?php echo htmlspecialchars($msg); ?>
        </div>

        <h2>Registered Books</h2>

        <?php
        foreach($_SESSION['books'] as $id => $book) 
        {

            echo "<div class='books'>";
            echo "ID: " . htmlspecialchars($id) . "<br>";
            echo "Name: " .htmlspecialchars($book['name']) . "<br>";
            echo "Author: " .htmlspecialchars($book['author']);
            echo "</div>";
        }
        ?>

    </div>

</body>
</html>
