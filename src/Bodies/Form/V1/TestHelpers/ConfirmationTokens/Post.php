<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\TestHelpers\ConfirmationTokens;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'expand' => 'nested',
        'payment_method_data' => 'nested',
        'payment_method_options' => 'nested',
        'shipping' => 'nested',
    ];

    protected const array VALIDATION = [
        'payment_method' => [
            'maxLength' => 5000,
        ],
    ];

    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
    /**
     * ID of an existing PaymentMethod.
     */
    public string $payment_method {
        set {
            $this->assigning('payment_method', $value);
            $this->payment_method = $value;
        }
    }
    /**
     * If provided, this hash will be used to create a PaymentMethod.
     */
    public \StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post\MethodDataDTO $payment_method_data;
    /**
     * Payment-method-specific configuration for this ConfirmationToken.
     */
    public \StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post\MethodOptionsDTO $payment_method_options;
    /**
     * Return URL used to confirm the Intent.
     */
    public string $return_url;
    /**
     * Indicates that you intend to make future payments with this ConfirmationToken's payment method.
     *
     * The presence of this property will [attach the payment method](https://docs.stripe.com/payments/save-during-payment) to the PaymentIntent's Customer, if present, after the PaymentIntent is confirmed and any required actions from the user are complete.
     */
    public \StripeSDK\Enums\SetupFutureUsage\ConfirmationTokenEnum $setup_future_usage;
    /**
     * Shipping information for this ConfirmationToken.
     */
    public \StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post\ConfirmationTokensShippingDTO $shipping;
}
