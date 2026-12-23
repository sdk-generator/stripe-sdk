<?php

declare(strict_types=1);

namespace SdkTests;

use \GuzzleHttp\Psr7\Response;
use \PHPUnit\Framework\TestCase;
use \Psr\Http\Message\RequestInterface;
use \SDKClient\Authentication\{Basic, Security};
use \SDKClient\Transport\Transport;
use \SDKRuntime\Connector;
use \StripeSDK\Api\V1PaymentIntentsApi;
use \StripeSDK\DTOs\PaymentIntent;
use \StripeSDK\DTOs\V1\PaymentIntents\{Post, Post\AutomaticPaymentMethods};
use \StripeSDK\Enums\V1\PaymentIntents\Post\AutomaticPaymentMethodsAllowRedirects;

final class PaymentIntentExampleTest extends TestCase
{
    public function testTheQuickStartSendsTheNestedPaymentMethodsForm(): void
    {
        $transport = $this->createMock(Transport::class);
        $transport->expects($this->once())->method('send')
            ->willReturnCallback(static function (RequestInterface $request): Response {
                self::assertSame('POST', $request->getMethod());
                self::assertSame('https://api.stripe.com/v1/payment_intents', (string) $request->getUri());
                self::assertSame('Basic ' . base64_encode('example-secret:'), $request->getHeaderLine('Authorization'));
                self::assertSame('application/x-www-form-urlencoded', $request->getHeaderLine('Content-Type'));
                parse_str((string) $request->getBody(), $fields);
                self::assertEquals([
                    'amount' => '2000',
                    'currency' => 'eur',
                    'automatic_payment_methods' => ['enabled' => 'true', 'allow_redirects' => 'always'],
                ], $fields);

                return new Response(200, ['Content-Type' => 'application/json'], '{"object":"payment_intent","id":"pi_example","amount":2000}');
            });

        $connector = new Connector(
            'https://api.stripe.com',
            http_errors: true,
            transport: $transport,
            security: new Security(['basicAuth' => new Basic('example-secret', '')]),
        );
        $body = new Post();
        $body->amount = 2000;
        $body->currency = 'eur';
        $body->automatic_payment_methods = new AutomaticPaymentMethods();
        $body->automatic_payment_methods->enabled = true;
        $body->automatic_payment_methods->allow_redirects = AutomaticPaymentMethodsAllowRedirects::Always;

        $intent = V1PaymentIntentsApi::post($body, connector: $connector);

        self::assertInstanceOf(PaymentIntent::class, $intent);
        self::assertSame('pi_example', $intent->id);
    }
}
