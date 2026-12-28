<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class FundingInstructionsBankTransferAbaRecord extends DTO
{
    #[Required]
    public Address $account_holder_address;

    #[Required, Length(max: 5000)]
    public string $account_holder_name;

    #[Required, Length(max: 5000)]
    public string $account_number;

    #[Required, Length(max: 5000)]
    public string $account_type;

    #[Required]
    public Address $bank_address;

    #[Required, Length(max: 5000)]
    public string $bank_name;

    #[Required, Length(max: 5000)]
    public string $routing_number;
}
