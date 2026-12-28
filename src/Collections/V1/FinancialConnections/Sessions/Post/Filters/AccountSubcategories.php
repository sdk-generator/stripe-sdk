<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\FinancialConnections\Sessions\Post\Filters;

use \StripeSDK\Enums\BankConnectionsResourceLinkAccountSessionFiltersAccountSubcategories;
use \TypedArray\TypedMap;

final class AccountSubcategories extends TypedMap
{
    protected BankConnectionsResourceLinkAccountSessionFiltersAccountSubcategories $type;
}
