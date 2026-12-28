<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use \SDKClient\Authentication\{Basic, Security};
use \SDKRuntime\Connector;
use \StripeSDK\Api\V1\PaymentIntentsApi;
use \StripeSDK\DTOs\V1\PaymentIntents\Get\Response200;

$key = getenv('STRIPE_SECRET_KEY') ?: throw new RuntimeException('Set STRIPE_SECRET_KEY.');
$connector = new Connector(
    PaymentIntentsApi::SERVERS[0]['url'],
    http_errors: true,
    security: new Security(['basicAuth' => new Basic($key, '')]),
);

$page = PaymentIntentsApi::get(connector: $connector);
if ($page instanceof Response200) {
    echo count($page->data), " payment intents on this page\n";
}
