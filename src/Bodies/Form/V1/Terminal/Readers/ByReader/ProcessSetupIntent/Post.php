<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\Terminal\Readers\ByReader\ProcessSetupIntent;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'expand' => 'nested',
        'process_config' => 'nested',
    ];

    public const array REQUIRED_FIELDS = [
        'allow_redisplay',
        'setup_intent',
    ];

    protected const array VALIDATION = [
        'setup_intent' => [
            'maxLength' => 5000,
        ],
    ];

    /**
     * This field indicates whether this payment method can be shown again to its customer in a checkout flow. Stripe products such as Checkout and Elements use this field to determine whether a payment method can be shown as a saved payment method in a checkout flow.
     */
    public \StripeSDK\Enums\AllowRedisplayEnum $allow_redisplay;
    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
    /**
     * Configuration overrides for this setup, such as MOTO and customer cancellation settings.
     */
    public \StripeSDK\DTOs\V1\Terminal\Readers\ByReader\ProcessSetupIntent\Post\ProcessConfigDTO $process_config;
    /**
     * The ID of the SetupIntent to process on the reader.
     */
    public string $setup_intent {
        set {
            $this->assigning('setup_intent', $value);
            $this->setup_intent = $value;
        }
    }
}
