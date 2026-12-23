<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostSourcesSourceBody extends DTO
{
    public int $amount;

    public StringMap $expand;

    public PostSourcesSourceBodyMandate $mandate;

    public string|stdClass $metadata;

    public PostSourcesSourceBodyOwner $owner;

    public PostSourcesSourceBodySourceOrder $source_order;
}
