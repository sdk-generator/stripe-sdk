<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    PostPaymentIntentsBodyPaymentMethodOptionsUsBankAccountOption1FinancialConnectionsPermissions,
    PostPaymentIntentsBodyPaymentMethodOptionsUsBankAccountOption1FinancialConnectionsPrefetch
};

final class PostPaymentIntentsBodyPaymentMethodOptionsUsBankAccountOption1FinancialConnections extends DTO
{
    public PostPaymentIntentsBodyPaymentMethodOptionsUsBankAccountOption1FinancialConnectionsFilters $filters;

    public PostPaymentIntentsBodyPaymentMethodOptionsUsBankAccountOption1FinancialConnectionsPermissions $permissions;

    public PostPaymentIntentsBodyPaymentMethodOptionsUsBankAccountOption1FinancialConnectionsPrefetch $prefetch;

    #[Length(max: 5000)]
    public string $return_url;
}
