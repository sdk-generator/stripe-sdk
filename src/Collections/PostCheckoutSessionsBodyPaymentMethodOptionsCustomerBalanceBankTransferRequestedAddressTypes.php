<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\RequestedAddressTypes;
use \TypedArray\TypedMap;

final class PostCheckoutSessionsBodyPaymentMethodOptionsCustomerBalanceBankTransferRequestedAddressTypes extends TypedMap
{
    protected RequestedAddressTypes $type;
}
