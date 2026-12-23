<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SetupIntents\Post\PaymentMethodOptions\UsBankAccount;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    PostSetupIntentsBodyPaymentMethodOptionsUsBankAccountFinancialConnectionsPermissions,
    PostSetupIntentsBodyPaymentMethodOptionsUsBankAccountFinancialConnectionsPrefetch
};
use \StripeSDK\DTOs\V1\SetupIntents\Post\PaymentMethodOptions\UsBankAccount\FinancialConnections\Filters;

final class FinancialConnections extends DTO
{
    public Filters $filters;

    public PostSetupIntentsBodyPaymentMethodOptionsUsBankAccountFinancialConnectionsPermissions $permissions;

    public PostSetupIntentsBodyPaymentMethodOptionsUsBankAccountFinancialConnectionsPrefetch $prefetch;

    #[Length(max: 5000)]
    public string $return_url;
}
