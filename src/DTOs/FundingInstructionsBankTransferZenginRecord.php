<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;

final class FundingInstructionsBankTransferZenginRecord extends DTO
{
    #[Required]
    public Address $account_holder_address;

    #[Length(max: 5000), NullableField]
    public ?string $account_holder_name;

    #[Length(max: 5000), NullableField]
    public ?string $account_number;

    #[Length(max: 5000), NullableField]
    public ?string $account_type;

    #[Required]
    public Address $bank_address;

    #[Length(max: 5000), NullableField]
    public ?string $bank_code;

    #[Length(max: 5000), NullableField]
    public ?string $bank_name;

    #[Length(max: 5000), NullableField]
    public ?string $branch_code;

    #[Length(max: 5000), NullableField]
    public ?string $branch_name;
}
