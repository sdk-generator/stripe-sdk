<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\RequestedAddressTypes2;
use \TypedArray\TypedMap;

final class PostCustomersCustomerFundingInstructionsBodyBankTransferRequestedAddressTypes extends TypedMap
{
    protected RequestedAddressTypes2 $type;
}
