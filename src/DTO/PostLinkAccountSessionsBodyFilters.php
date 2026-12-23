<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostLinkAccountSessionsBodyFiltersAccountSubcategories;
use \StripeSDK\Enums\RequirePaymentMethodSupport;

final class PostLinkAccountSessionsBodyFilters extends DTO
{
    public PostLinkAccountSessionsBodyFiltersAccountSubcategories $account_subcategories;

    #[Length(max: 5000)]
    public string $country;

    public RequirePaymentMethodSupport $require_payment_method_support;
}
