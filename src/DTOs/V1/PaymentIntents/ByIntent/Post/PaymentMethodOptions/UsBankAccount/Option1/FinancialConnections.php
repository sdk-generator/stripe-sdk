<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\UsBankAccount\Option1;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    PostPaymentIntentsIntentBodyPaymentMethodOptionsUsBankAccountOption1FinancialConnectionsPermissions,
    PostPaymentIntentsIntentBodyPaymentMethodOptionsUsBankAccountOption1FinancialConnectionsPrefetch
};
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\UsBankAccount\Option1\FinancialConnections\Filters;

final class FinancialConnections extends DTO
{
    public Filters $filters;

    public PostPaymentIntentsIntentBodyPaymentMethodOptionsUsBankAccountOption1FinancialConnectionsPermissions $permissions;

    public PostPaymentIntentsIntentBodyPaymentMethodOptionsUsBankAccountOption1FinancialConnectionsPrefetch $prefetch;

    #[Length(max: 5000)]
    public string $return_url;
}
