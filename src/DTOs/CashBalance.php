<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\IntegerMap;

final class CashBalance extends DTO
{
    public ?IntegerMap $available;

    #[Required, Length(max: 5000)]
    public string $customer;

    #[Length(max: 5000), NullableField]
    public ?string $customer_account;

    #[Required]
    public bool $livemode;

    #[Wire('object')]
    public const string OBJECT = 'cash_balance';

    #[Required]
    public CustomerBalanceCustomerBalanceSettings $settings;
}
