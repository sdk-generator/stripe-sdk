<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\FundingInstructionsBankTransferFinancialAddressArray;
use \StripeSDK\Enums\FundingInstructionsBankTransferType;

final class FundingInstructionsBankTransfer extends DTO
{
    #[Required, Length(max: 5000)]
    public string $country;

    #[Required]
    public FundingInstructionsBankTransferFinancialAddressArray $financial_addresses;

    #[Required]
    public FundingInstructionsBankTransferType $type;
}
