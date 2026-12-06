function.php
<?php
// functions.php - helper functions for the Week 2 tutorial

// Exercise 12: turn a number into a nice price string, e.g. 850 -> "Rs. 850"
function formatPrice($price)
{
    return "Rs. " . number_format($price);
}

// Exercise 13: return only the products priced at or below $maxPrice
function getProductsUnderPrice(array $products, $maxPrice)
{
    $result = array_filter($products, function ($product) use ($maxPrice) {
        return $product["price"] <= $maxPrice;
    });

    // array_values() just tidies the keys back to 0, 1, 2...
    return array_values($result);
}
