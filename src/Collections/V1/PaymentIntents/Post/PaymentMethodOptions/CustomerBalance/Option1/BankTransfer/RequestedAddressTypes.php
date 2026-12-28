<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\PaymentIntents\Post\PaymentMethodOptions\CustomerBalance\Option1\BankTransfer;

use \StripeSDK\Enums\CheckoutCustomerBalanceBankTransferPaymentMethodOptionsRequestedAddressTypes;
use \TypedArray\TypedCollection;

final class RequestedAddressTypes extends TypedCollection
{
    protected CheckoutCustomerBalanceBankTransferPaymentMethodOptionsRequestedAddressTypes $type;
}
