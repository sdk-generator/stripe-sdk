<?php
declare(strict_types=1);

namespace StripeSDK\Collections\CheckoutCustomerBalanceBankTransferPaymentMethodOptions;

use \StripeSDK\Enums\CheckoutCustomerBalanceBankTransferPaymentMethodOptionsRequestedAddressTypes;
use \TypedArray\TypedCollection;

final class RequestedAddressTypes extends TypedCollection
{
    protected CheckoutCustomerBalanceBankTransferPaymentMethodOptionsRequestedAddressTypes $type;
}
