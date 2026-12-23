<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\BankConnectionsResourceAccountholderType;

final class BankConnectionsResourceAccountholder extends DTO
{
    public string|Account $account;

    public string|Customer $customer;

    #[Length(max: 5000)]
    public string $customer_account;

    #[Required]
    public BankConnectionsResourceAccountholderType $type;
}
