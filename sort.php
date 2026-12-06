<html>
<head>
    <title>PHP Sorting Functions</title>

    <style>
        body 
        {
          font-family: Arial;background-color: lightgreen;margin: 0;padding: 20px;
        }

        .container 
        {
          width: 500px;margin: 40px auto;padding: 25px;background-color: white;border-radius: 10px;box-shadow: 0 0 10px gray;
        }

        h2 
        {
          text-align: center;color: green;
        }

        h3 
        {
          color: white;background-color: green;padding: 10px;border-radius: 5px;
        }

        .result 
        {
          background-color: lightyellow;padding: 12px;margin-bottom: 15px;border-left: 5px solid orange;border-radius: 5px;
        }

        pre 
        {
          color: darkblue;font-size: 15px;
        }

    </style>

</head>
<body>

<div class="container">

    <h2>PHP Array Sorting</h2>

    <?php

    $numbers = [40, 10, 30, 20];

    echo "<div class='result'>";
    echo "<h3>Original Array</h3>";
    echo "<pre>";
    print_r($numbers);
    echo "</pre></div>";

    sort($numbers);

    echo "<div class='result'>";
    echo "<h3>Ascending Order (sort)</h3>";
    echo "<pre>";
    print_r($numbers);
    echo "</pre></div>";

    rsort($numbers);

    echo "<div class='result'>";
    echo "<h3>Descending Order (rsort)</h3>";
    echo "<pre>";
    print_r($numbers);
    echo "</pre></div>";

    $names = ["John", "David", "Alice"];

    asort($names);

    echo "<div class='result'>";
    echo "<h3>Associative Sort (asort)</h3>";
    echo "<pre>";
    print_r($names);
    echo "</pre></div>";

    $marks = ["John" => 80,"David" => 90,"Alice" => 70];

    ksort($marks);

    echo "<div class='result'>";
    echo "<h3>Key Sort (ksort)</h3>";
    echo "<pre>";
    print_r($marks);
    echo "</pre></div>";

    ?>

</div>

</body>
</html>
