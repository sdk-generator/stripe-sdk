<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    PostSetupIntentsIntentConfirmBodyPaymentMethodOptionsUsBankAccountFinancialConnectionsPermissions,
    PostSetupIntentsIntentConfirmBodyPaymentMethodOptionsUsBankAccountFinancialConnectionsPrefetch
};

final class PostSetupIntentsIntentConfirmBodyPaymentMethodOptionsUsBankAccountFinancialConnections extends DTO
{
    public PostSetupIntentsIntentConfirmBodyPaymentMethodOptionsUsBankAccountFinancialConnectionsFilters $filters;

    public PostSetupIntentsIntentConfirmBodyPaymentMethodOptionsUsBankAccountFinancialConnectionsPermissions $permissions;

    public PostSetupIntentsIntentConfirmBodyPaymentMethodOptionsUsBankAccountFinancialConnectionsPrefetch $prefetch;

    #[Length(max: 5000)]
    public string $return_url;
}
