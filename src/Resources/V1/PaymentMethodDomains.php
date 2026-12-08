<?php

declare(strict_types=1);

namespace StripeSDK\Resources\V1;

final class PaymentMethodDomains extends \StripeSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/v1/payment_method_domains',
        'security' => [
            [
                'basicAuth' => [],
            ],
            [
                'bearerAuth' => [],
            ],
        ],
        'success' => [
            200,
            'default',
        ],
        'errors' => [
            'default' => '\\StripeSDK\\DTOs\\Error',
        ],
        'errorResponses' => [
            'default' => [
                'type' => '\\StripeSDK\\DTOs\\Error',
                'schemaNullable' => false,
            ],
        ],
        'responseTypes' => [
            200 => [
                'type' => '\\StripeSDK\\Responses\\V1\\PaymentMethodDomains\\GetStatus200',
                'schemaNullable' => false,
            ],
            'default' => [
                'type' => '\\StripeSDK\\DTOs\\Error',
                'schemaNullable' => false,
            ],
        ],
        'requestMediaType' => 'application/x-www-form-urlencoded',
    ];

    /**
     * List payment method domains
     *
     * <p>Lists the details of existing payment method domains.</p>
     */
    public function get(\StripeSDK\Bodies\Form\V1\PaymentMethodDomains\Get|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\StripeSDK\Params\Query\V1\PaymentMethodDomains\Get $query = null): \StripeSDK\Responses\V1\PaymentMethodDomains\GetStatus200|\StripeSDK\DTOs\Error|null
    {
        /** @var \StripeSDK\Responses\V1\PaymentMethodDomains\GetStatus200|\StripeSDK\DTOs\Error|null $result */
        $result = $this->executeInputs(self::operation(self::GET), body: $body, query: $query);
        return $result;
    }

    private const array POST = [
        'method' => 'POST',
        'path' => '/v1/payment_method_domains',
        'security' => [
            [
                'basicAuth' => [],
            ],
            [
                'bearerAuth' => [],
            ],
        ],
        'success' => [
            200,
            'default',
        ],
        'errors' => [
            'default' => '\\StripeSDK\\DTOs\\Error',
        ],
        'errorResponses' => [
            'default' => [
                'type' => '\\StripeSDK\\DTOs\\Error',
                'schemaNullable' => false,
            ],
        ],
        'responseTypes' => [
            200 => [
                'type' => '\\StripeSDK\\DTOs\\Payment\\MethodDomain',
                'schemaNullable' => false,
            ],
            'default' => [
                'type' => '\\StripeSDK\\DTOs\\Error',
                'schemaNullable' => false,
            ],
        ],
        'requestMediaType' => 'application/x-www-form-urlencoded',
    ];

    /**
     * Create a payment method domain
     *
     * <p>Creates a payment method domain.</p>
     */
    public function post(\StripeSDK\Bodies\Form\V1\PaymentMethodDomains\Post $body): \StripeSDK\DTOs\Payment\MethodDomain|\StripeSDK\DTOs\Error|null
    {
        /** @var \StripeSDK\DTOs\Payment\MethodDomain|\StripeSDK\DTOs\Error|null $result */
        $result = $this->executeInputs(self::operation(self::POST), body: $body);
        return $result;
    }

    private const array GET_BY_PAYMENT_METHOD_DOMAIN = [
        'method' => 'GET',
        'path' => '/v1/payment_method_domains/{payment_method_domain}',
        'security' => [
            [
                'basicAuth' => [],
            ],
            [
                'bearerAuth' => [],
            ],
        ],
        'success' => [
            200,
            'default',
        ],
        'errors' => [
            'default' => '\\StripeSDK\\DTOs\\Error',
        ],
        'errorResponses' => [
            'default' => [
                'type' => '\\StripeSDK\\DTOs\\Error',
                'schemaNullable' => false,
            ],
        ],
        'responseTypes' => [
            200 => [
                'type' => '\\StripeSDK\\DTOs\\Payment\\MethodDomain',
                'schemaNullable' => false,
            ],
            'default' => [
                'type' => '\\StripeSDK\\DTOs\\Error',
                'schemaNullable' => false,
            ],
        ],
        'validation' => [
            'payment_method_domain' => [
                'maxLength' => 5000,
            ],
        ],
        'requestMediaType' => 'application/x-www-form-urlencoded',
    ];

    /**
     * Retrieve a payment method domain
     *
     * <p>Retrieves the details of an existing payment method domain.</p>
     */
    public function getByPaymentMethodDomain(string $payment_method_domain, \StripeSDK\Bodies\Form\V1\PaymentMethodDomains\ByPaymentMethodDomain\Get|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\StripeSDK\Params\Query\V1\PaymentMethodDomains\ByPaymentMethodDomain\Get $query = null): \StripeSDK\DTOs\Payment\MethodDomain|\StripeSDK\DTOs\Error|null
    {
        /** @var \StripeSDK\DTOs\Payment\MethodDomain|\StripeSDK\DTOs\Error|null $result */
        $result = $this->executeInputs(self::operation(self::GET_BY_PAYMENT_METHOD_DOMAIN), path: ['payment_method_domain' => $payment_method_domain], body: $body, query: $query);
        return $result;
    }

    private const array POST_BY_PAYMENT_METHOD_DOMAIN = [
        'method' => 'POST',
        'path' => '/v1/payment_method_domains/{payment_method_domain}',
        'security' => [
            [
                'basicAuth' => [],
            ],
            [
                'bearerAuth' => [],
            ],
        ],
        'success' => [
            200,
            'default',
        ],
        'errors' => [
            'default' => '\\StripeSDK\\DTOs\\Error',
        ],
        'errorResponses' => [
            'default' => [
                'type' => '\\StripeSDK\\DTOs\\Error',
                'schemaNullable' => false,
            ],
        ],
        'responseTypes' => [
            200 => [
                'type' => '\\StripeSDK\\DTOs\\Payment\\MethodDomain',
                'schemaNullable' => false,
            ],
            'default' => [
                'type' => '\\StripeSDK\\DTOs\\Error',
                'schemaNullable' => false,
            ],
        ],
        'validation' => [
            'payment_method_domain' => [
                'maxLength' => 5000,
            ],
        ],
        'requestMediaType' => 'application/x-www-form-urlencoded',
    ];

    /**
     * Update a payment method domain
     *
     * <p>Updates an existing payment method domain.</p>
     */
    public function postByPaymentMethodDomain(string $payment_method_domain, \StripeSDK\Bodies\Form\V1\PaymentMethodDomains\ByPaymentMethodDomain\Post|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value): \StripeSDK\DTOs\Payment\MethodDomain|\StripeSDK\DTOs\Error|null
    {
        /** @var \StripeSDK\DTOs\Payment\MethodDomain|\StripeSDK\DTOs\Error|null $result */
        $result = $this->executeInputs(self::operation(self::POST_BY_PAYMENT_METHOD_DOMAIN), path: ['payment_method_domain' => $payment_method_domain], body: $body);
        return $result;
    }
}
