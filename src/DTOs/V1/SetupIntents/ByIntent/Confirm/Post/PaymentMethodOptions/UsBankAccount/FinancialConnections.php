<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SetupIntents\ByIntent\Confirm\Post\PaymentMethodOptions\UsBankAccount;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    PostSetupIntentsIntentConfirmBodyPaymentMethodOptionsUsBankAccountFinancialConnectionsPermissions,
    PostSetupIntentsIntentConfirmBodyPaymentMethodOptionsUsBankAccountFinancialConnectionsPrefetch
};
use \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Confirm\Post\PaymentMethodOptions\UsBankAccount\FinancialConnections\Filters;

final class FinancialConnections extends DTO
{
    public Filters $filters;

    public PostSetupIntentsIntentConfirmBodyPaymentMethodOptionsUsBankAccountFinancialConnectionsPermissions $permissions;

    public PostSetupIntentsIntentConfirmBodyPaymentMethodOptionsUsBankAccountFinancialConnectionsPrefetch $prefetch;

    #[Length(max: 5000)]
    public string $return_url;
}
