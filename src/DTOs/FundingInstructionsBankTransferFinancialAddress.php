<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\FundingInstructionsBankTransferFinancialAddress\SupportedNetworks;
use \StripeSDK\Enums\FundingInstructionsBankTransferFinancialAddressType;

final class FundingInstructionsBankTransferFinancialAddress extends DTO
{
    public FundingInstructionsBankTransferAbaRecord $aba;

    public FundingInstructionsBankTransferIbanRecord $iban;

    public FundingInstructionsBankTransferSortCodeRecord $sort_code;

    public FundingInstructionsBankTransferSpeiRecord $spei;

    public SupportedNetworks $supported_networks;

    public FundingInstructionsBankTransferSwiftRecord $swift;

    #[Required]
    public FundingInstructionsBankTransferFinancialAddressType $type;

    public FundingInstructionsBankTransferZenginRecord $zengin;
}
