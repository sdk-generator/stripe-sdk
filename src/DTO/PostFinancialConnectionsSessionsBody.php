<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    PostFinancialConnectionsSessionsBodyPermissions, PostFinancialConnectionsSessionsBodyPrefetch, StringMap
};

final class PostFinancialConnectionsSessionsBody extends DTO
{
    #[Required]
    public PostFinancialConnectionsSessionsBodyAccountHolder $account_holder;

    public StringMap $expand;

    public PostFinancialConnectionsSessionsBodyFilters $filters;

    public PostFinancialConnectionsSessionsBodyLimits $limits;

    public PostFinancialConnectionsSessionsBodyManualEntry $manual_entry;

    #[Required]
    public PostFinancialConnectionsSessionsBodyPermissions $permissions;

    public PostFinancialConnectionsSessionsBodyPrefetch $prefetch;

    #[Length(max: 5000)]
    public string $return_url;
}
