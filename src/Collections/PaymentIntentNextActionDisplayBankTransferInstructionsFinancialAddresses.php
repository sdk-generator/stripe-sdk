<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\FundingInstructionsBankTransferFinancialAddress;
use \TypedArray\TypedCollection;

final class PaymentIntentNextActionDisplayBankTransferInstructionsFinancialAddresses extends TypedCollection
{
    protected FundingInstructionsBankTransferFinancialAddress $type;
}
