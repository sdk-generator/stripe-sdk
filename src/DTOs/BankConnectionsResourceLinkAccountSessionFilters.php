<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\BankConnectionsResourceLinkAccountSessionFiltersAccountSubcategories;
use \StripeSDK\Enums\RequirePaymentMethodSupport;

final class BankConnectionsResourceLinkAccountSessionFilters extends DTO
{
    public ?BankConnectionsResourceLinkAccountSessionFiltersAccountSubcategories $account_subcategories;

    #[Length(max: 5000), NullableField]
    public ?string $country;

    public RequirePaymentMethodSupport $require_payment_method_support;
}
