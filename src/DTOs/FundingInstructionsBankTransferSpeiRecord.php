<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class FundingInstructionsBankTransferSpeiRecord extends DTO
{
    #[Required]
    public Address $account_holder_address;

    #[Required, Length(max: 5000)]
    public string $account_holder_name;

    #[Required]
    public Address $bank_address;

    #[Required, Length(max: 5000)]
    public string $bank_code;

    #[Required, Length(max: 5000)]
    public string $bank_name;

    #[Required, Length(max: 5000)]
    public string $clabe;
}
