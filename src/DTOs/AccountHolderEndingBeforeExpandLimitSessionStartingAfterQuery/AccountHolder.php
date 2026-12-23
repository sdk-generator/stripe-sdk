<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\AccountHolderEndingBeforeExpandLimitSessionStartingAfterQuery;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class AccountHolder extends DTO
{
    #[Length(max: 5000)]
    public string $account;

    #[Length(max: 5000)]
    public string $customer;

    #[Length(max: 5000)]
    public string $customer_account;
}
