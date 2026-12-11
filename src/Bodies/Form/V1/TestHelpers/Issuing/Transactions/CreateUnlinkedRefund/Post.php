<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\TestHelpers\Issuing\Transactions\CreateUnlinkedRefund;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'expand' => 'nested',
        'merchant_data' => 'nested',
        'purchase_details' => 'nested',
    ];

    public const array REQUIRED_FIELDS = [
        'amount',
        'card',
    ];

    protected const array VALIDATION = [
        'card' => [
            'maxLength' => 5000,
        ],
    ];

    /**
     * The total amount to attempt to refund. This amount is in the provided currency, or defaults to the cards currency, and in the [smallest currency unit](https://docs.stripe.com/currencies#zero-decimal).
     */
    public int $amount;
    /**
     * Card associated with this unlinked refund transaction.
     */
    public string $card {
        set {
            $this->assigning('card', $value);
            $this->card = $value;
        }
    }
    /**
     * The currency of the unlinked refund. If not provided, defaults to the currency of the card. Three-letter [ISO currency code](https://www.iso.org/iso-4217-currency-codes.html), in lowercase. Must be a [supported currency](https://stripe.com/docs/currencies).
     * Format: currency
     */
    public string $currency;
    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
    /**
     * Details about the seller (grocery store, e-commerce website, etc.) where the card authorization happened.
     */
    public \StripeSDK\DTOs\V1\TestHelpers\Issuing\Transactions\CreateUnlinkedRefund\Post\MerchantDataDTO $merchant_data;
    /**
     * Additional purchase information that is optionally provided by the merchant.
     */
    public \StripeSDK\DTOs\V1\TestHelpers\Issuing\Transactions\CreateUnlinkedRefund\Post\PurchaseDetailsDTO $purchase_details;
}
