<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use ZalTrack\Client;

$client = new Client(); // reads ZALTRACK_API_KEY
try {
    $response = $client->request('GET', '/account');
    if ($response instanceof ZalTrack\JsonResponse) {
        print_r($response->data);
    }
} catch (ZalTrack\Exception\ApiException $exception) {
    fwrite(STDERR, sprintf("HTTP %d: %s\n", $exception->status, $exception->getMessage()));
}
