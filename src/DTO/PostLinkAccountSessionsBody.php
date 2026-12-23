<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{PostLinkAccountSessionsBodyPermissions, PostLinkAccountSessionsBodyPrefetch, StringMap};

final class PostLinkAccountSessionsBody extends DTO
{
    #[Required]
    public PostLinkAccountSessionsBodyAccountHolder $account_holder;

    public StringMap $expand;

    public PostLinkAccountSessionsBodyFilters $filters;

    public PostLinkAccountSessionsBodyLimits $limits;

    public PostLinkAccountSessionsBodyManualEntry $manual_entry;

    #[Required]
    public PostLinkAccountSessionsBodyPermissions $permissions;

    public PostLinkAccountSessionsBodyPrefetch $prefetch;

    #[Length(max: 5000)]
    public string $return_url;
}
