<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\PaymentIntents\Post\PaymentMethodOptions\CustomerBalance\Option1\BankTransferRequestedAddressTypes;
use \TypedArray\TypedCollection;

final class PostPaymentIntentsBodyPaymentMethodOptionsCustomerBalanceOption1BankTransferRequestedAddressTypes extends TypedCollection
{
    protected BankTransferRequestedAddressTypes $type;
}
