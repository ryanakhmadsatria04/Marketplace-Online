<?php

function orders_file_path(): string
{
    return __DIR__ . '/orders.json';
}

function load_orders(): array
{
    $file = orders_file_path();

    if (!file_exists($file)) {
        return [];
    }

    $json = file_get_contents($file);
    $data = json_decode($json, true);

    if (!is_array($data)) {
        return [];
    }

    return $data;
}

function save_orders(array $orders): void
{
    $file = orders_file_path();
    file_put_contents($file, json_encode($orders, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}


