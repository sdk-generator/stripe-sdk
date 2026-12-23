<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\AccountType;
use \TypedArray\TypedCollection;

final class CheckoutFinancialConnectionsPaymentMethodOptionsFiltersAccountSubcategories extends TypedCollection
{
    protected AccountType $type;
}
