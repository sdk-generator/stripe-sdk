<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Sources\BySource;

use \stdClass;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Sources\BySource\Post\{Mandate, Owner, SourceOrder};

final class Post extends DTO
{
    public int $amount;

    public StringMap $expand;

    public Mandate $mandate;

    public string|stdClass $metadata;

    public Owner $owner;

    public SourceOrder $source_order;
}
