<?php

declare(strict_types=1);

namespace StripeSDK\V1\Tax;

final class Calculations extends \StripeSDK\StripeAPISDK
{
    /** POST /v1/tax/calculations [operationId: PostTaxCalculations] */
    /**
     * Create a Calculation
     *
     * <p>Calculates tax based on the input and returns a Tax <code>Calculation</code> object.</p>
     */
    public static function post(\StripeSDK\Bodies\Form\V1\Tax\Calculations\Post $body): \StripeSDK\DTOs\Tax\Calculation|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Tax\Calculations::class)->post($body);
    }

    /** GET /v1/tax/calculations/{calculation} [operationId: GetTaxCalculationsCalculation] */
    /**
     * Retrieve a Calculation
     *
     * <p>Retrieves a Tax <code>Calculation</code> object, if the calculation hasn’t expired.</p>
     */
    public static function getByCalculation(string $calculation, \StripeSDK\Bodies\Form\V1\Tax\Calculations\ByCalculation\Get|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\StripeSDK\Params\Query\V1\Tax\Calculations\ByCalculation\Get $query = null): \StripeSDK\DTOs\Tax\Calculation|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Tax\Calculations::class)->getByCalculation($calculation, $body, $query);
    }
}
