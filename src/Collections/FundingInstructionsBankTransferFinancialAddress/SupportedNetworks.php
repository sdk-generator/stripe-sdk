<?php
declare(strict_types=1);

namespace StripeSDK\Collections\FundingInstructionsBankTransferFinancialAddress;

use \StripeSDK\Enums\FundingInstructionsBankTransferFinancialAddressSupportedNetworks;
use \TypedArray\TypedCollection;

final class SupportedNetworks extends TypedCollection
{
    protected FundingInstructionsBankTransferFinancialAddressSupportedNetworks $type;
}
