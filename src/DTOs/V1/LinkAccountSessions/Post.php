<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\LinkAccountSessions;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{PostLinkAccountSessionsBodyPermissions, PostLinkAccountSessionsBodyPrefetch, StringMap};
use \StripeSDK\DTOs\V1\LinkAccountSessions\Post\{AccountHolder, Filters, Limits, ManualEntry};

final class Post extends DTO
{
    #[Required]
    public AccountHolder $account_holder;

    public StringMap $expand;

    public Filters $filters;

    public Limits $limits;

    public ManualEntry $manual_entry;

    #[Required]
    public PostLinkAccountSessionsBodyPermissions $permissions;

    public PostLinkAccountSessionsBodyPrefetch $prefetch;

    #[Length(max: 5000)]
    public string $return_url;
}
