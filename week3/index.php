
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Week 2 - Advanced PHP</title>
</head>
<body>

    <h1>Week 2 - Advanced PHP</h1>
    <p>Full Stack Web Development - Week 2 Tutorial</p>

    <?php
        // Exercise 2: Create an associative array

        $product = [
            "name" => "Wireless Mouse",
            "price" => 850,
            "stock" => 12
        ];

        // Display product details

        echo "<h2>Product Details</h2>";

        echo "Product Name: " . $product["name"] . "<br>";
        echo "Price: Rs. " . $product["price"] . "<br>";
        echo "Stock: " . $product["stock"];
    ?>
    
    <?php

    // Exercise 3: Create a product catalogue

    $products = [
        [
            "id" => 101,
            "name" => "Wireless Mouse",
            "category" => "Accessories",
            "price" => 850,
            "stock" => 12
        ],
        [
            "id" => 102,
            "name" => "USB-C Cable",
            "category" => "Accessories",
            "price" => 350,
            "stock" => 25
        ],
        [
            "id" => 103,
            "name" => "Keyboard",
            "category" => "Accessories",
            "price" => 1200,
            "stock" => 15
        ],
        [
            "id" => 104,
            "name" => "Laptop",
            "category" => "Electronics",
            "price" => 65000,
            "stock" => 8
        ],
        [
            "id" => 105,
            "name" => "Headphones",
            "category" => "Electronics",
            "price" => 1800,
            "stock" => 20
        ]
    ];

    // Display product catalogue

    echo "<h2>Product Catalogue</h2>";

    foreach ($products as $product) {
        echo "<h3>" . $product["name"] . "</h3>";
        echo "ID: " . $product["id"] . "<br>";
        echo "Category: " . $product["category"] . "<br>";
        echo "Price: Rs. " . $product["price"] . "<br>";
        echo "Stock: " . $product["stock"] . "<br><br>";
    }

    ?>
</body>
</html>
