<?php
declare(strict_types=1);

namespace StripeSDK\Collections\CheckoutFinancialConnectionsPaymentMethodOptionsFilters;

use \StripeSDK\Enums\CheckoutFinancialConnectionsPaymentMethodOptionsFiltersAccountSubcategories;
use \TypedArray\TypedCollection;

final class AccountSubcategories extends TypedCollection
{
    protected CheckoutFinancialConnectionsPaymentMethodOptionsFiltersAccountSubcategories $type;
}
