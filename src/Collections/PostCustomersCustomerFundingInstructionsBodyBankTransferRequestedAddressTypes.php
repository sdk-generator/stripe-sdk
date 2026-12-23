<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\Customers\ByCustomer\FundingInstructions\Post\BankTransferRequestedAddressTypes;
use \TypedArray\TypedMap;

final class PostCustomersCustomerFundingInstructionsBodyBankTransferRequestedAddressTypes extends TypedMap
{
    protected BankTransferRequestedAddressTypes $type;
}
