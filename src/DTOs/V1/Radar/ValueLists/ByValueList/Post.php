<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Radar\ValueLists\ByValueList;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class Post extends DTO
{
    #[Length(max: 100)]
    public string $alias;

    public StringMap $expand;

    public StringMap $metadata;

    #[Length(max: 100)]
    public string $name;
}
