<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\RequestedAddressTypes;
use \TypedArray\TypedCollection;

final class PostPaymentIntentsIntentBodyPaymentMethodOptionsCustomerBalanceOption1BankTransferRequestedAddressTypes extends TypedCollection
{
    protected RequestedAddressTypes $type;
}
