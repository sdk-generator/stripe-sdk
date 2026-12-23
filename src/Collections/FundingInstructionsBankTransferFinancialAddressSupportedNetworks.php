<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\SupportedNetworks2;
use \TypedArray\TypedCollection;

final class FundingInstructionsBankTransferFinancialAddressSupportedNetworks extends TypedCollection
{
    protected SupportedNetworks2 $type;
}
