<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;

final class TreasuryFinancialAccountsResourceAbaRecord extends DTO
{
    #[Required, Length(max: 5000)]
    public string $account_holder_name;

    #[Length(max: 5000), NullableField]
    public ?string $account_number;

    #[Required, Length(max: 5000)]
    public string $account_number_last4;

    #[Required, Length(max: 5000)]
    public string $bank_name;

    #[Required, Length(max: 5000)]
    public string $routing_number;
}
