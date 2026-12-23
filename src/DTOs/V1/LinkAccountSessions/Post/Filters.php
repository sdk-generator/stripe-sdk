<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\LinkAccountSessions\Post;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostLinkAccountSessionsBodyFiltersAccountSubcategories;
use \StripeSDK\Enums\V1\LinkAccountSessions\Post\FiltersRequirePaymentMethodSupport;

final class Filters extends DTO
{
    public PostLinkAccountSessionsBodyFiltersAccountSubcategories $account_subcategories;

    #[Length(max: 5000)]
    public string $country;

    public FiltersRequirePaymentMethodSupport $require_payment_method_support;
}
