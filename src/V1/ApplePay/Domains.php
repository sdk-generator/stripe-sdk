<?php

declare(strict_types=1);

namespace StripeSDK\V1\ApplePay;

final class Domains extends \StripeSDK\StripeAPISDK
{
    /** GET /v1/apple_pay/domains [operationId: GetApplePayDomains] */
    /**
     * <p>List apple pay domains.</p>
     */
    public static function get(\StripeSDK\Bodies\Form\V1\ApplePay\Domains\Get|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\StripeSDK\Params\Query\V1\ApplePay\Domains\Get $query = null): \StripeSDK\Responses\V1\ApplePay\Domains\GetStatus200|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\ApplePay\Domains::class)->get($body, $query);
    }

    /** POST /v1/apple_pay/domains [operationId: PostApplePayDomains] */
    /**
     * <p>Create an apple pay domain.</p>
     */
    public static function post(\StripeSDK\Bodies\Form\V1\ApplePay\Domains\Post $body): \StripeSDK\DTOs\ApplePayDomain|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\ApplePay\Domains::class)->post($body);
    }

    /** DELETE /v1/apple_pay/domains/{domain} [operationId: DeleteApplePayDomainsDomain] */
    /**
     * <p>Delete an apple pay domain.</p>
     */
    public static function deleteByDomain(string $domain, \StripeSDK\Bodies\Form\V1\ApplePay\Domains\ByDomain\Delete|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value): \StripeSDK\DTOs\Deleted\ApplePayDomain|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\ApplePay\Domains::class)->deleteByDomain($domain, $body);
    }

    /** GET /v1/apple_pay/domains/{domain} [operationId: GetApplePayDomainsDomain] */
    /**
     * <p>Retrieve an apple pay domain.</p>
     */
    public static function getByDomain(string $domain, \StripeSDK\Bodies\Form\V1\ApplePay\Domains\ByDomain\Get|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\StripeSDK\Params\Query\V1\ApplePay\Domains\ByDomain\Get $query = null): \StripeSDK\DTOs\ApplePayDomain|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\ApplePay\Domains::class)->getByDomain($domain, $body, $query);
    }
}
