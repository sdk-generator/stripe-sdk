<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\TaxIDsOwnerType;

final class TaxIDsOwner extends DTO
{
    public string|Account $account;

    public string|Application $application;

    public string|Customer $customer;

    #[Length(max: 5000), NullableField]
    public ?string $customer_account;

    #[Required]
    public TaxIDsOwnerType $type;
}
