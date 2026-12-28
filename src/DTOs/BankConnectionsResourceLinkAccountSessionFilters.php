<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\BankConnectionsResourceLinkAccountSessionFilters\AccountSubcategories;
use \StripeSDK\Enums\BankConnectionsResourceLinkAccountSessionFiltersRequirePaymentMethodSupport;

final class BankConnectionsResourceLinkAccountSessionFilters extends DTO
{
    public ?AccountSubcategories $account_subcategories;

    #[Length(max: 5000), NullableField]
    public ?string $country;

    public BankConnectionsResourceLinkAccountSessionFiltersRequirePaymentMethodSupport $require_payment_method_support;
}
