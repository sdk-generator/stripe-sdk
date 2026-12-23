<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\CustomerBalance\Option1\BankTransferRequestedAddressTypes;
use \TypedArray\TypedCollection;

final class PostPaymentIntentsIntentBodyPaymentMethodOptionsCustomerBalanceOption1BankTransferRequestedAddressTypes extends TypedCollection
{
    protected BankTransferRequestedAddressTypes $type;
}
