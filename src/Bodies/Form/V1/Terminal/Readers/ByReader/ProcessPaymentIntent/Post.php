<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\Terminal\Readers\ByReader\ProcessPaymentIntent;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'expand' => 'nested',
        'process_config' => 'nested',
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
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
    /**
     * The ID of the PaymentIntent to process on the reader.
     */
    public string $payment_intent {
        set {
            $this->assigning('payment_intent', $value);
            $this->payment_intent = $value;
        }
    }
    /**
     * Configuration overrides for this transaction, such as tipping and customer cancellation settings.
     */
    public \StripeSDK\DTOs\V1\Terminal\Readers\ByReader\ProcessPaymentIntent\Post\ProcessConfigDTO $process_config;
}
