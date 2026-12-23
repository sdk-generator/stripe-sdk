<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\Checkout\Session;
use \StripeSDK\Enums\CustomerBalanceTransactionType;

final class CustomerBalanceTransaction extends DTO
{
    #[Required]
    public int $amount;

    public string|Session|null $checkout_session;

    #[Required]
    public int $created;

    public string|CreditNote|null $credit_note;

    #[Required]
    public string $currency;

    #[Required]
    public string|Customer $customer;

    #[Length(max: 5000), NullableField]
    public ?string $customer_account;

    #[Length(max: 5000), NullableField]
    public ?string $description;

    #[Required]
    public int $ending_balance;

    #[Required, Length(max: 5000)]
    public string $id;

    public string|Invoice|null $invoice;

    #[Required]
    public bool $livemode;

    public ?StringMap $metadata;

    #[Wire('object')]
    public const string OBJECT = 'customer_balance_transaction';

    #[Required]
    public CustomerBalanceTransactionType $type;
}
