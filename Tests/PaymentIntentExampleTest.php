<?php
declare(strict_types=1);

namespace SdkTests;

use PHPUnit\Framework\TestCase;
use SDKGenerator\Runtime\Security\BasicAuthCredentials;
use SDKGenerator\Runtime\Security\SecurityCredentials;
use SDKGenerator\Runtime\Transport\HttpResponse;
use SDKGenerator\Runtime\Transport\TransportInterface;
use StripeSDK\Bodies\Form\V1\PaymentIntents\Post;
use StripeSDK\Configuration;
use StripeSDK\DTOs\Payment\Intent;
use StripeSDK\DTOs\V1\PaymentIntents\Post\PaymentMethodsDTO;
use StripeSDK\StripeAPISDK;
use StripeSDK\V1\PaymentIntents;

final class PaymentIntentExampleTest extends TestCase
{
    public function testTheQuickStartSendsTheNestedPaymentMethodsForm(): void
    {
        $transport = new class implements TransportInterface {
            public array $requests = [];

            public function send(string $method, string $url, array $headers, ?string $body): HttpResponse
            {
                $this->requests[] = compact('method', 'url', 'headers', 'body');

                return new HttpResponse(200, '{"object":"payment_intent","id":"pi_example","amount":2000}');
            }
        };
        $configuration = new Configuration();
        $configuration->transport = $transport;
        $configuration->securityCredentials = new SecurityCredentials([
            'basicAuth' => new BasicAuthCredentials('example-secret', ''),
        ]);
        StripeAPISDK::configure($configuration);

        $intent = PaymentIntents::post(new Post(
            amount: 2000,
            currency: 'eur',
            automatic_payment_methods: new PaymentMethodsDTO((object) ['enabled' => true]),
        ));

        self::assertInstanceOf(Intent::class, $intent);
        self::assertSame('pi_example', $intent->id);
        self::assertCount(1, $transport->requests);
        $request = $transport->requests[0];
        self::assertSame('POST', $request['method']);
        self::assertSame('https://api.stripe.com/v1/payment_intents', $request['url']);
        self::assertSame('Basic ' . base64_encode('example-secret:'), $request['headers']['Authorization']);
        self::assertSame('application/x-www-form-urlencoded', $request['headers']['Content-Type']);
        parse_str($request['body'], $fields);
        self::assertEquals([
            'amount' => '2000',
            'currency' => 'eur',
            'automatic_payment_methods' => ['enabled' => 'true'],
        ], $fields);
    }
}
