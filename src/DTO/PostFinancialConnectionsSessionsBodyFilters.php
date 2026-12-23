<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostFinancialConnectionsSessionsBodyFiltersAccountSubcategories;
use \StripeSDK\Enums\RequirePaymentMethodSupport;

final class PostFinancialConnectionsSessionsBodyFilters extends DTO
{
    public PostFinancialConnectionsSessionsBodyFiltersAccountSubcategories $account_subcategories;

    #[Length(max: 5000)]
    public string $country;

    public RequirePaymentMethodSupport $require_payment_method_support;
}
