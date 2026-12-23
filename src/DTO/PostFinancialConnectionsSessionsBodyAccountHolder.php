<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type9;

final class PostFinancialConnectionsSessionsBodyAccountHolder extends DTO
{
    #[Length(max: 5000)]
    public string $account;

    #[Length(max: 5000)]
    public string $customer;

    #[Length(max: 5000)]
    public string $customer_account;

    #[Required]
    public Type9 $type;
}
