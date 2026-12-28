<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\FinancialConnections\Sessions\Post;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\BankConnectionsResourceAccountholderType;

final class AccountHolder extends DTO
{
    #[Length(max: 5000)]
    public string $account;

    #[Length(max: 5000)]
    public string $customer;

    #[Length(max: 5000)]
    public string $customer_account;

    #[Required]
    public BankConnectionsResourceAccountholderType $type;
}
