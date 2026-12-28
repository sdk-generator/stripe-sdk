<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\FinancialConnections\Sessions\Post;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\V1\FinancialConnections\Sessions\Post\Filters\AccountSubcategories;
use \StripeSDK\Enums\BankConnectionsResourceLinkAccountSessionFiltersRequirePaymentMethodSupport;

final class Filters extends DTO
{
    public AccountSubcategories $account_subcategories;

    #[Length(max: 5000)]
    public string $country;

    public BankConnectionsResourceLinkAccountSessionFiltersRequirePaymentMethodSupport $require_payment_method_support;
}
