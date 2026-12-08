<?php

declare(strict_types=1);

namespace StripeSDK\V1;

final class PaymentLinks extends \StripeSDK\StripeAPISDK
{
    /** GET /v1/payment_links [operationId: GetPaymentLinks] */
    /**
     * List all payment links
     *
     * <p>Returns a list of your payment links.</p>
     */
    public static function get(\StripeSDK\Bodies\Form\V1\PaymentLinks\Get|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\StripeSDK\Params\Query\V1\PaymentLinks\Get $query = null): \StripeSDK\Responses\V1\PaymentLinks\GetStatus200|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\PaymentLinks::class)->get($body, $query);
    }

    /** POST /v1/payment_links [operationId: PostPaymentLinks] */
    /**
     * Create a payment link
     *
     * <p>Creates a payment link.</p>
     */
    public static function post(\StripeSDK\Bodies\Form\V1\PaymentLinks\Post $body): \StripeSDK\DTOs\Payment\Link|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\PaymentLinks::class)->post($body);
    }

    /** GET /v1/payment_links/{payment_link} [operationId: GetPaymentLinksPaymentLink] */
    /**
     * Retrieve payment link
     *
     * <p>Retrieve a payment link.</p>
     */
    public static function getByPaymentLink(string $payment_link, \StripeSDK\Bodies\Form\V1\PaymentLinks\ByPaymentLink\Get|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\StripeSDK\Params\Query\V1\PaymentLinks\ByPaymentLink\Get $query = null): \StripeSDK\DTOs\Payment\Link|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\PaymentLinks::class)->getByPaymentLink($payment_link, $body, $query);
    }

    /** POST /v1/payment_links/{payment_link} [operationId: PostPaymentLinksPaymentLink] */
    /**
     * Update a payment link
     *
     * <p>Updates a payment link.</p>
     */
    public static function postByPaymentLink(string $payment_link, \StripeSDK\Bodies\Form\V1\PaymentLinks\ByPaymentLink\Post|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value): \StripeSDK\DTOs\Payment\Link|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\PaymentLinks::class)->postByPaymentLink($payment_link, $body);
    }
}
