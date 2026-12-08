<?php

declare(strict_types=1);

namespace StripeSDK\V1;

final class CountrySpecs extends \StripeSDK\StripeAPISDK
{
    /** GET /v1/country_specs [operationId: GetCountrySpecs] */
    /**
     * List Country Specs
     *
     * <p>Lists all Country Spec objects available in the API.</p>
     */
    public static function get(\StripeSDK\Bodies\Form\V1\CountrySpecs\Get|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\StripeSDK\Params\Query\V1\CountrySpecs\Get $query = null): \StripeSDK\Responses\V1\CountrySpecs\GetStatus200|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\CountrySpecs::class)->get($body, $query);
    }

    /** GET /v1/country_specs/{country} [operationId: GetCountrySpecsCountry] */
    /**
     * Retrieve a Country Spec
     *
     * <p>Returns a Country Spec for a given Country code.</p>
     */
    public static function getByCountry(string $country, \StripeSDK\Bodies\Form\V1\CountrySpecs\ByCountry\Get|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\StripeSDK\Params\Query\V1\CountrySpecs\ByCountry\Get $query = null): \StripeSDK\DTOs\CountrySpec|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\CountrySpecs::class)->getByCountry($country, $body, $query);
    }
}
