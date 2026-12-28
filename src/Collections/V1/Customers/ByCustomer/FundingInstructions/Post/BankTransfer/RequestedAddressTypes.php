<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\Customers\ByCustomer\FundingInstructions\Post\BankTransfer;

use \StripeSDK\Enums\V1\Customers\ByCustomer\FundingInstructions\Post\BankTransferRequestedAddressTypes;
use \TypedArray\TypedMap;

final class RequestedAddressTypes extends TypedMap
{
    protected BankTransferRequestedAddressTypes $type;
}
