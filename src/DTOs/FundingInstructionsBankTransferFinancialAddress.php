<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\FundingInstructionsBankTransferFinancialAddressSupportedNetworks;
use \StripeSDK\Enums\FundingInstructionsBankTransferFinancialAddressType;

final class FundingInstructionsBankTransferFinancialAddress extends DTO
{
    public FundingInstructionsBankTransferAbaRecord $aba;

    public FundingInstructionsBankTransferIbanRecord $iban;

    public FundingInstructionsBankTransferSortCodeRecord $sort_code;

    public FundingInstructionsBankTransferSpeiRecord $spei;

    public FundingInstructionsBankTransferFinancialAddressSupportedNetworks $supported_networks;

    public FundingInstructionsBankTransferSwiftRecord $swift;

    #[Required]
    public FundingInstructionsBankTransferFinancialAddressType $type;

    public FundingInstructionsBankTransferZenginRecord $zengin;
}
