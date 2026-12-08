<?php

declare(strict_types=1);

namespace StripeSDK\V1;

final class Quotes extends \StripeSDK\StripeAPISDK
{
    /** GET /v1/quotes [operationId: GetQuotes] */
    /**
     * List all quotes
     *
     * <p>Returns a list of your quotes.</p>
     */
    public static function get(\StripeSDK\Bodies\Form\V1\Quotes\Get|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\StripeSDK\Params\Query\V1\Quotes\Get $query = null): \StripeSDK\Responses\V1\Quotes\GetStatus200|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Quotes::class)->get($body, $query);
    }

    /** POST /v1/quotes [operationId: PostQuotes] */
    /**
     * Create a quote
     *
     * <p>A quote models prices and services for a customer. Default options for <code>header</code>, <code>description</code>, <code>footer</code>, and <code>expires_at</code> can be set in the dashboard via the <a href="https://dashboard.stripe.com/settings/billing/quote">quote template</a>.</p>
     */
    public static function post(\StripeSDK\Bodies\Form\V1\Quotes\Post|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value): \StripeSDK\DTOs\Quote|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Quotes::class)->post($body);
    }

    /** GET /v1/quotes/{quote} [operationId: GetQuotesQuote] */
    /**
     * Retrieve a quote
     *
     * <p>Retrieves the quote with the given ID.</p>
     */
    public static function getByQuote(string $quote, \StripeSDK\Bodies\Form\V1\Quotes\ByQuote\Get|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\StripeSDK\Params\Query\V1\Quotes\ByQuote\Get $query = null): \StripeSDK\DTOs\Quote|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Quotes::class)->getByQuote($quote, $body, $query);
    }

    /** POST /v1/quotes/{quote} [operationId: PostQuotesQuote] */
    /**
     * Update a quote
     *
     * <p>A quote models prices and services for a customer.</p>
     */
    public static function postByQuote(string $quote, \StripeSDK\Bodies\Form\V1\Quotes\ByQuote\Post|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value): \StripeSDK\DTOs\Quote|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Quotes::class)->postByQuote($quote, $body);
    }
}
