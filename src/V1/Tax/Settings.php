<?php

declare(strict_types=1);

namespace StripeSDK\V1\Tax;

final class Settings extends \StripeSDK\StripeAPISDK
{
    /** GET /v1/tax/settings [operationId: GetTaxSettings] */
    /**
     * Retrieve settings
     *
     * <p>Retrieves Tax <code>Settings</code> for a merchant.</p>
     */
    public static function get(\StripeSDK\Bodies\Form\V1\Tax\Settings\Get|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\StripeSDK\Params\Query\V1\Tax\Settings\Get $query = null): \StripeSDK\DTOs\Tax\Settings|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Tax\Settings::class)->get($body, $query);
    }

    /** POST /v1/tax/settings [operationId: PostTaxSettings] */
    /**
     * Update settings
     *
     * <p>Updates Tax <code>Settings</code> parameters used in tax calculations. All parameters are editable but none can be removed once set. Check the returned Tax <code>Settings</code> object and validate that its status is <code>active</code>.</p>
     */
    public static function post(\StripeSDK\Bodies\Form\V1\Tax\Settings\Post|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value): \StripeSDK\DTOs\Tax\Settings|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Tax\Settings::class)->post($body);
    }
}
