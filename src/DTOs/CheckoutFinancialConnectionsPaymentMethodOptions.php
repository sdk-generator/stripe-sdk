<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    CheckoutFinancialConnectionsPaymentMethodOptionsPermissions,
    CheckoutFinancialConnectionsPaymentMethodOptionsPrefetch
};

final class CheckoutFinancialConnectionsPaymentMethodOptions extends DTO
{
    public CheckoutFinancialConnectionsPaymentMethodOptionsFilters $filters;

    public CheckoutFinancialConnectionsPaymentMethodOptionsPermissions $permissions;

    public ?CheckoutFinancialConnectionsPaymentMethodOptionsPrefetch $prefetch;

    #[Length(max: 5000)]
    public string $return_url;
}
