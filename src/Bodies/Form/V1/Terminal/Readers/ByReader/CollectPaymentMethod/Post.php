<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\Terminal\Readers\ByReader\CollectPaymentMethod;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'collect_config' => 'nested',
        'expand' => 'nested',
    ];

    public const array REQUIRED_FIELDS = [
        'payment_intent',
    ];

    protected const array VALIDATION = [
        'payment_intent' => [
            'maxLength' => 5000,
        ],
    ];

    /**
     * Configuration overrides for this collection, such as tipping, surcharging, and customer cancellation settings.
     */
    public \StripeSDK\DTOs\V1\Terminal\Readers\ByReader\CollectPaymentMethod\Post\CollectConfigDTO $collect_config;
    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
    /**
     * The ID of the PaymentIntent to collect a payment method for.
     */
    public string $payment_intent {
        set {
            $this->assigning('payment_intent', $value);
            $this->payment_intent = $value;
        }
    }
}
