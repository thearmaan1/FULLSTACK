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
    // Exercise 14: load our function library
    require_once "functions.php";

    // ---------------------------------------------------------
    // Exercise 1: Indexed array + foreach
    // ---------------------------------------------------------
    $categories = ["Laptops", "Phones", "Accessories", "Audio"];
    ?>
    <h2>Exercise 1: Categories</h2>
    <ul>
        <?php foreach ($categories as $category): ?>
            <li><?= htmlspecialchars($category) ?></li>
        <?php endforeach; ?>
    </ul>

    <?php
    // ---------------------------------------------------------
    // Exercise 2: Associative array
    // ---------------------------------------------------------
    $product = [
        "name"  => "Wireless Mouse",
        "price" => 850,
        "stock" => 12
    ];
    ?>
    <h2>Exercise 2: Single Product</h2>
    <p>Name: <?= $product["name"] ?></p>
    <p>Price: <?= formatPrice($product["price"]) ?></p>
    <p>Stock: <?= $product["stock"] ?></p>

    <?php
    // ---------------------------------------------------------
    // Exercise 3: Multi-dimensional array (the catalogue)
    // ---------------------------------------------------------
    $products = [
        ["id" => 101, "name" => "Wireless Mouse",      "category" => "Accessories", "price" => 850,   "stock" => 12],
        ["id" => 102, "name" => "USB-C Cable",         "category" => "Accessories", "price" => 350,   "stock" => 25],
        ["id" => 103, "name" => "Gaming Laptop",       "category" => "Laptops",     "price" => 95000, "stock" => 5],
        ["id" => 104, "name" => "Smartphone",          "category" => "Phones",      "price" => 32000, "stock" => 8],
        ["id" => 105, "name" => "Bluetooth Headphones","category" => "Audio",       "price" => 2500,  "stock" => 0],
        ["id" => 106, "name" => "Phone Case",          "category" => "Accessories", "price" => 450,   "stock" => 30]
    ];
    ?>

    <!-- Exercise 4: foreach product list -->
    <h2>Exercise 4: Product List</h2>
    <ul>
        <?php foreach ($products as $p): ?>
            <li>
                <?= htmlspecialchars($p["name"]) ?>
                | Category: <?= htmlspecialchars($p["category"]) ?>
                | Price: <?= formatPrice($p["price"]) ?>
                | Stock: <?= $p["stock"] ?>
            </li>
        <?php endforeach; ?>
    </ul>

    <?php
    // ---------------------------------------------------------
    // Exercise 5: array_filter - price greater than 500
    // ---------------------------------------------------------
    $expensive = array_filter($products, function ($p) {
        return $p["price"] > 500;
    });
    ?>
    <h2>Exercise 5: Products Over Rs. 500</h2>
    <ul>
        <?php foreach ($expensive as $p): ?>
            <li><?= htmlspecialchars($p["name"]) ?> - <?= formatPrice($p["price"]) ?></li>
        <?php endforeach; ?>
    </ul>

    <?php
    // ---------------------------------------------------------
    // Exercise 6: array_filter - stock below 10
    // ---------------------------------------------------------
    $lowStock = array_filter($products, function ($p) {
        return $p["stock"] < 10;
    });
    ?>
    <h2>Exercise 6: Low Stock (below 10)</h2>
    <ul>
        <?php foreach ($lowStock as $p): ?>
            <li><?= htmlspecialchars($p["name"]) ?> - Stock: <?= $p["stock"] ?></li>
        <?php endforeach; ?>
    </ul>

    <?php
    // ---------------------------------------------------------
    // Exercise 7: array_map - just the names
    // ---------------------------------------------------------
    $names = array_map(function ($p) {
        return $p["name"];
    }, $products);
    ?>
    <h2>Exercise 7: Product Names</h2>
    <ul>
        <?php foreach ($names as $name): ?>
            <li><?= htmlspecialchars($name) ?></li>
        <?php endforeach; ?>
    </ul>

    <?php
    // ---------------------------------------------------------
    // Exercise 8: array_map - display strings (original untouched)
    // ---------------------------------------------------------
    $displayStrings = array_map(function ($p) {
        return $p["name"] . " - " . formatPrice($p["price"]);
    }, $products);
    ?>
    <h2>Exercise 8: Display Strings</h2>
    <ul>
        <?php foreach ($displayStrings as $text): ?>
            <li><?= htmlspecialchars($text) ?></li>
        <?php endforeach; ?>
    </ul>

    <?php
    // ---------------------------------------------------------
    // Exercise 9: array_reduce - total value of all stock
    // ---------------------------------------------------------
    $totalValue = array_reduce($products, function ($carry, $p) {
        return $carry + ($p["price"] * $p["stock"]);
    }, 0);
    ?>
    <h2>Exercise 9: Total Stock Value</h2>
    <p>Total value of all stock: <strong><?= formatPrice($totalValue) ?></strong></p>

    <?php
    // ---------------------------------------------------------
    // Exercise 10: array_reduce - count products in stock
    // ---------------------------------------------------------
    $inStockCount = array_reduce($products, function ($carry, $p) {
        return $p["stock"] > 0 ? $carry + 1 : $carry;
    }, 0);
    ?>
    <h2>Exercise 10: Products In Stock</h2>
    <p><?= $inStockCount ?> out of <?= count($products) ?> products have stock greater than zero.</p>

    <?php
    // ---------------------------------------------------------
    // Exercise 11: array_reverse - reversed copy
    // ---------------------------------------------------------
    $reversed = array_reverse($products);
    ?>
    <h2>Exercise 11: Reversed Catalogue</h2>
    <p>Original order:</p>
    <ol>
        <?php foreach ($products as $p): ?>
            <li><?= htmlspecialchars($p["name"]) ?></li>
        <?php endforeach; ?>
    </ol>
    <p>Reversed order:</p>
    <ol>
        <?php foreach ($reversed as $p): ?>
            <li><?= htmlspecialchars($p["name"]) ?></li>
        <?php endforeach; ?>
    </ol>

    <!-- Exercise 12 is the formatPrice() function in functions.php.
         It's used for every price shown on this page. -->

    <?php
    // ---------------------------------------------------------
    // Exercise 13: getProductsUnderPrice() with a limit of 1000
    // ---------------------------------------------------------
    $affordable = getProductsUnderPrice($products, 1000);
    ?>
    <h2>Exercise 13: Products At or Under Rs. 1,000</h2>
    <ul>
        <?php foreach ($affordable as $p): ?>
            <li><?= htmlspecialchars($p["name"]) ?> - <?= formatPrice($p["price"]) ?></li>
        <?php endforeach; ?>
    </ul>
</body>
</html>


