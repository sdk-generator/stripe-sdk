<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\RequestedAddressTypes;
use \TypedArray\TypedCollection;

final class PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsCustomerBalanceOption1BankTransferRequestedAddressTypes extends TypedCollection
{
    protected RequestedAddressTypes $type;
}
