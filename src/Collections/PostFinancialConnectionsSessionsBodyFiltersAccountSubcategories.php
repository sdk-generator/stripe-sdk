<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\AccountSubcategories;
use \TypedArray\TypedMap;

final class PostFinancialConnectionsSessionsBodyFiltersAccountSubcategories extends TypedMap
{
    protected AccountSubcategories $type;
}
