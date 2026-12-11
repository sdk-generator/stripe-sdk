<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use SDKGenerator\Runtime\Security\BasicAuthCredentials;
use SDKGenerator\Runtime\Security\SecurityCredentials;
use StripeSDK\Bodies\Form\V1\PaymentIntents\Post as PaymentIntentRequest;
use StripeSDK\Configuration;
use StripeSDK\DTOs\V1\PaymentIntents\Post\PaymentMethodsDTO;
use StripeSDK\StripeAPISDK;
use StripeSDK\V1\PaymentIntents;

$secretKey = getenv('STRIPE_SECRET_KEY');
if ($secretKey === false || $secretKey === '') {
    throw new RuntimeException('Set STRIPE_SECRET_KEY to a Stripe test secret key.');
}

$configuration = new Configuration();
$configuration->securityCredentials = new SecurityCredentials(['basicAuth' => new BasicAuthCredentials($secretKey, '')]);
StripeAPISDK::configure($configuration);

$intent = PaymentIntents::post(new PaymentIntentRequest(
    amount: 2000,
    currency: 'eur',
    automatic_payment_methods: new PaymentMethodsDTO((object) ['enabled' => true]),
));

echo json_encode($intent, JSON_THROW_ON_ERROR), "\n";
