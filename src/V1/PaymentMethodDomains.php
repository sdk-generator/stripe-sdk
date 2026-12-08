<?php

declare(strict_types=1);

namespace StripeSDK\V1;

final class PaymentMethodDomains extends \StripeSDK\StripeAPISDK
{
    /** GET /v1/payment_method_domains [operationId: GetPaymentMethodDomains] */
    /**
     * List payment method domains
     *
     * <p>Lists the details of existing payment method domains.</p>
     */
    public static function get(\StripeSDK\Bodies\Form\V1\PaymentMethodDomains\Get|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\StripeSDK\Params\Query\V1\PaymentMethodDomains\Get $query = null): \StripeSDK\Responses\V1\PaymentMethodDomains\GetStatus200|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\PaymentMethodDomains::class)->get($body, $query);
    }

    /** POST /v1/payment_method_domains [operationId: PostPaymentMethodDomains] */
    /**
     * Create a payment method domain
     *
     * <p>Creates a payment method domain.</p>
     */
    public static function post(\StripeSDK\Bodies\Form\V1\PaymentMethodDomains\Post $body): \StripeSDK\DTOs\Payment\MethodDomain|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\PaymentMethodDomains::class)->post($body);
    }

    /** GET /v1/payment_method_domains/{payment_method_domain} [operationId: GetPaymentMethodDomainsPaymentMethodDomain] */
    /**
     * Retrieve a payment method domain
     *
     * <p>Retrieves the details of an existing payment method domain.</p>
     */
    public static function getByPaymentMethodDomain(string $payment_method_domain, \StripeSDK\Bodies\Form\V1\PaymentMethodDomains\ByPaymentMethodDomain\Get|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\StripeSDK\Params\Query\V1\PaymentMethodDomains\ByPaymentMethodDomain\Get $query = null): \StripeSDK\DTOs\Payment\MethodDomain|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\PaymentMethodDomains::class)->getByPaymentMethodDomain($payment_method_domain, $body, $query);
    }

    /** POST /v1/payment_method_domains/{payment_method_domain} [operationId: PostPaymentMethodDomainsPaymentMethodDomain] */
    /**
     * Update a payment method domain
     *
     * <p>Updates an existing payment method domain.</p>
     */
    public static function postByPaymentMethodDomain(string $payment_method_domain, \StripeSDK\Bodies\Form\V1\PaymentMethodDomains\ByPaymentMethodDomain\Post|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value): \StripeSDK\DTOs\Payment\MethodDomain|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\PaymentMethodDomains::class)->postByPaymentMethodDomain($payment_method_domain, $body);
    }
}
