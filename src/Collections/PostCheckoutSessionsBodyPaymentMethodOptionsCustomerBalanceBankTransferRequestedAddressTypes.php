<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\Checkout\Sessions\Post\PaymentMethodOptions\CustomerBalance\BankTransferRequestedAddressTypes;
use \TypedArray\TypedMap;

final class PostCheckoutSessionsBodyPaymentMethodOptionsCustomerBalanceBankTransferRequestedAddressTypes extends TypedMap
{
    protected BankTransferRequestedAddressTypes $type;
}
