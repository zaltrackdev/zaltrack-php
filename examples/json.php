<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use ZalTrack\Client;

$client = new Client(); // reads ZALTRACK_API_KEY
$response = $client->searchZalando(['query' => 'nike trainers']);
echo json_encode($response->data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES), "\n";
