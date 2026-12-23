<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\CheckoutCustomerBalanceBankTransferPaymentMethodOptionsRequestedAddressTypesItem;
use \TypedArray\TypedCollection;

final class CheckoutCustomerBalanceBankTransferPaymentMethodOptionsRequestedAddressTypes extends TypedCollection
{
    protected CheckoutCustomerBalanceBankTransferPaymentMethodOptionsRequestedAddressTypesItem $type;
}
