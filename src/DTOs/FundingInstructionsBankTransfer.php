<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\FundingInstructionsBankTransferFinancialAddresses;
use \StripeSDK\Enums\Type27;

final class FundingInstructionsBankTransfer extends DTO
{
    #[Required, Length(max: 5000)]
    public string $country;

    #[Required]
    public FundingInstructionsBankTransferFinancialAddresses $financial_addresses;

    #[Required]
    public Type27 $type;
}
