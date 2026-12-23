<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodOptions\UsBankAccount;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    PostSetupIntentsIntentBodyPaymentMethodOptionsUsBankAccountFinancialConnectionsPermissions,
    PostSetupIntentsIntentBodyPaymentMethodOptionsUsBankAccountFinancialConnectionsPrefetch
};
use \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodOptions\UsBankAccount\FinancialConnections\Filters;

final class FinancialConnections extends DTO
{
    public Filters $filters;

    public PostSetupIntentsIntentBodyPaymentMethodOptionsUsBankAccountFinancialConnectionsPermissions $permissions;

    public PostSetupIntentsIntentBodyPaymentMethodOptionsUsBankAccountFinancialConnectionsPrefetch $prefetch;

    #[Length(max: 5000)]
    public string $return_url;
}
