<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\FinancialConnections\Sessions\Post;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostFinancialConnectionsSessionsBodyFiltersAccountSubcategories;
use \StripeSDK\Enums\V1\FinancialConnections\Sessions\Post\FiltersRequirePaymentMethodSupport;

final class Filters extends DTO
{
    public PostFinancialConnectionsSessionsBodyFiltersAccountSubcategories $account_subcategories;

    #[Length(max: 5000)]
    public string $country;

    public FiltersRequirePaymentMethodSupport $require_payment_method_support;
}
