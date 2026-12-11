<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\TestHelpers\Treasury\ReceivedDebits;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'expand' => 'nested',
        'initiating_payment_method_details' => 'nested',
    ];

    public const array REQUIRED_FIELDS = [
        'amount',
        'currency',
        'financial_account',
        'network',
    ];

    protected const array VALIDATION = [
        'description' => [
            'maxLength' => 5000,
        ],
    ];

    /**
     * Amount (in cents) to be transferred.
     */
    public int $amount;
    /**
     * Three-letter [ISO currency code](https://www.iso.org/iso-4217-currency-codes.html), in lowercase. Must be a [supported currency](https://stripe.com/docs/currencies).
     * Format: currency
     */
    public string $currency;
    /**
     * An arbitrary string attached to the object. Often useful for displaying to users.
     */
    public string $description {
        set {
            $this->assigning('description', $value);
            $this->description = $value;
        }
    }
    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
    /**
     * The FinancialAccount to pull funds from.
     */
    public string $financial_account;
    /**
     * Initiating payment method details for the object.
     */
    public \StripeSDK\DTOs\V1\TestHelpers\Treasury\ReceivedDebits\Post\MethodDetailsDTO $initiating_payment_method_details;
    /**
     * Specifies the network rails to be used. If not set, will default to the PaymentMethod's preferred network. See the [docs](https://docs.stripe.com/treasury/money-movement/timelines) to learn more about money movement timelines for each network type.
     */
    public \StripeSDK\Enums\Network\TransfersPaymentMethodDetailsUsBankAccountEnum $network;
}
