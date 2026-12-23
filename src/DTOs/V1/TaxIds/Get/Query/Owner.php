<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TaxIds\Get\Query;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\TaxIds\Get\Query\OwnerType;

final class Owner extends DTO
{
    public string $account;

    #[Length(max: 5000)]
    public string $customer;

    #[Length(max: 5000)]
    public string $customer_account;

    #[Required]
    public OwnerType $type;
}
