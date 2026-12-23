<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    PostSetupIntentsIntentBodyPaymentMethodOptionsUsBankAccountFinancialConnectionsPermissions,
    PostSetupIntentsIntentBodyPaymentMethodOptionsUsBankAccountFinancialConnectionsPrefetch
};

final class PostSetupIntentsIntentBodyPaymentMethodOptionsUsBankAccountFinancialConnections extends DTO
{
    public PostSetupIntentsIntentBodyPaymentMethodOptionsUsBankAccountFinancialConnectionsFilters $filters;

    public PostSetupIntentsIntentBodyPaymentMethodOptionsUsBankAccountFinancialConnectionsPermissions $permissions;

    public PostSetupIntentsIntentBodyPaymentMethodOptionsUsBankAccountFinancialConnectionsPrefetch $prefetch;

    #[Length(max: 5000)]
    public string $return_url;
}
