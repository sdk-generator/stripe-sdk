<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Tokens\Post;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{AccountHolderType, AccountType4};

final class BankAccount extends DTO
{
    #[Length(max: 5000)]
    public string $account_holder_name;

    #[Length(max: 5000)]
    public AccountHolderType $account_holder_type;

    #[Required, Length(max: 5000)]
    public string $account_number;

    #[Length(max: 5000)]
    public AccountType4 $account_type;

    #[Required, Length(max: 5000)]
    public string $country;

    public string $currency;

    #[Length(max: 5000)]
    public string $payment_method;

    #[Length(max: 5000)]
    public string $routing_number;
}
