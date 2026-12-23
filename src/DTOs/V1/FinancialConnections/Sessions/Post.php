<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\FinancialConnections\Sessions;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    PostFinancialConnectionsSessionsBodyPermissions, PostFinancialConnectionsSessionsBodyPrefetch, StringMap
};
use \StripeSDK\DTOs\V1\FinancialConnections\Sessions\Post\{AccountHolder, Filters, Limits, ManualEntry};

final class Post extends DTO
{
    #[Required]
    public AccountHolder $account_holder;

    public StringMap $expand;

    public Filters $filters;

    public Limits $limits;

    public ManualEntry $manual_entry;

    #[Required]
    public PostFinancialConnectionsSessionsBodyPermissions $permissions;

    public PostFinancialConnectionsSessionsBodyPrefetch $prefetch;

    #[Length(max: 5000)]
    public string $return_url;
}
