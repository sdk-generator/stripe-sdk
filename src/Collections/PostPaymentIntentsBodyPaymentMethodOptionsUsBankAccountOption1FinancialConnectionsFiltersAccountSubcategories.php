<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\PaymentIntents\Post\PaymentMethodOptions\UsBankAccount\Option1\FinancialConnections\FiltersAccountSubcategories;
use \TypedArray\TypedCollection;

final class PostPaymentIntentsBodyPaymentMethodOptionsUsBankAccountOption1FinancialConnectionsFiltersAccountSubcategories extends TypedCollection
{
    protected FiltersAccountSubcategories $type;
}
