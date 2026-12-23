<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    PostSetupIntentsBodyPaymentMethodOptionsUsBankAccountFinancialConnectionsPermissions,
    PostSetupIntentsBodyPaymentMethodOptionsUsBankAccountFinancialConnectionsPrefetch
};

final class PostSetupIntentsBodyPaymentMethodOptionsUsBankAccountFinancialConnections extends DTO
{
    public PostSetupIntentsBodyPaymentMethodOptionsUsBankAccountFinancialConnectionsFilters $filters;

    public PostSetupIntentsBodyPaymentMethodOptionsUsBankAccountFinancialConnectionsPermissions $permissions;

    public PostSetupIntentsBodyPaymentMethodOptionsUsBankAccountFinancialConnectionsPrefetch $prefetch;

    #[Length(max: 5000)]
    public string $return_url;
}
