<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    PostPaymentIntentsIntentBodyPaymentMethodOptionsUsBankAccountOption1FinancialConnectionsPermissions,
    PostPaymentIntentsIntentBodyPaymentMethodOptionsUsBankAccountOption1FinancialConnectionsPrefetch
};

final class PostPaymentIntentsIntentBodyPaymentMethodOptionsUsBankAccountOption1FinancialConnections extends DTO
{
    public PostPaymentIntentsIntentBodyPaymentMethodOptionsUsBankAccountOption1FinancialConnectionsFilters $filters;

    public PostPaymentIntentsIntentBodyPaymentMethodOptionsUsBankAccountOption1FinancialConnectionsPermissions $permissions;

    public PostPaymentIntentsIntentBodyPaymentMethodOptionsUsBankAccountOption1FinancialConnectionsPrefetch $prefetch;

    #[Length(max: 5000)]
    public string $return_url;
}
