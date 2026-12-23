<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsUsBankAccountOption1FinancialConnectionsPermissions,
    PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsUsBankAccountOption1FinancialConnectionsPrefetch
};

final class PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsUsBankAccountOption1FinancialConnections extends DTO
{
    public PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsUsBankAccountOption1FinancialConnectionsFilters $filters;

    public PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsUsBankAccountOption1FinancialConnectionsPermissions $permissions;

    public PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsUsBankAccountOption1FinancialConnectionsPrefetch $prefetch;

    #[Length(max: 5000)]
    public string $return_url;
}
