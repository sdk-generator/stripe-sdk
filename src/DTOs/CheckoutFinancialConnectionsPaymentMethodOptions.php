<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\CheckoutFinancialConnectionsPaymentMethodOptions\{Permissions, Prefetch};

final class CheckoutFinancialConnectionsPaymentMethodOptions extends DTO
{
    public CheckoutFinancialConnectionsPaymentMethodOptionsFilters $filters;

    public Permissions $permissions;

    public ?Prefetch $prefetch;

    #[Length(max: 5000)]
    public string $return_url;
}
