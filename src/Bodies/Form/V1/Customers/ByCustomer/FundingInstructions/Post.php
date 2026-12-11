<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\Customers\ByCustomer\FundingInstructions;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'bank_transfer' => 'nested',
        'expand' => 'nested',
    ];

    public const array REQUIRED_FIELDS = [
        'bank_transfer',
        'currency',
        'funding_type',
    ];

    /**
     * Additional parameters for `bank_transfer` funding types
     */
    public \StripeSDK\DTOs\V1\Customers\ByCustomer\FundingInstructions\Post\BankTransferDTO $bank_transfer;
    /**
     * Three-letter [ISO currency code](https://www.iso.org/iso-4217-currency-codes.html), in lowercase. Must be a [supported currency](https://stripe.com/docs/currencies).
     * Format: currency
     */
    public string $currency;
    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
    /**
     * The `funding_type` to get the instructions for.
     */
    public \StripeSDK\Enums\FundingTypeEnum $funding_type;
}
