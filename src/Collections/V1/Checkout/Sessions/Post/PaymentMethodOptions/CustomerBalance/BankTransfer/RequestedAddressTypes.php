<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\Checkout\Sessions\Post\PaymentMethodOptions\CustomerBalance\BankTransfer;

use \StripeSDK\Enums\CheckoutCustomerBalanceBankTransferPaymentMethodOptionsRequestedAddressTypes;
use \TypedArray\TypedMap;

final class RequestedAddressTypes extends TypedMap
{
    protected CheckoutCustomerBalanceBankTransferPaymentMethodOptionsRequestedAddressTypes $type;
}
