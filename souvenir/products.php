<?php

function load_products()
{
    $file = __DIR__ . "/products.json";

    if (!file_exists($file)) {
        file_put_contents($file, "[]");
    }

    $products = json_decode(file_get_contents($file), true);

    if (!is_array($products)) {
        $products = [];
    }

    return $products;
}

function save_products($products)
{
    file_put_contents(
        __DIR__ . "/products.json",
        json_encode($products, JSON_PRETTY_PRINT)
    );
}