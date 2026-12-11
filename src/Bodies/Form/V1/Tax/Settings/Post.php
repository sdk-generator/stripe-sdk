<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\Tax\Settings;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'defaults' => 'nested',
        'expand' => 'nested',
        'head_office' => 'nested',
    ];

    /**
     * Default configuration to be used on Stripe Tax calculations.
     */
    public \StripeSDK\DTOs\V1\Tax\Settings\Post\SettingsDefaultsDTO $defaults;
    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
    /**
     * The place where your business is located.
     */
    public \StripeSDK\DTOs\V1\Tax\Settings\Post\HeadOfficeDTO $head_office;
}
