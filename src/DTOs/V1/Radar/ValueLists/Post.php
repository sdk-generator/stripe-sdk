<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Radar\ValueLists;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\V1\Radar\ValueLists\PostItemType;

final class Post extends DTO
{
    #[Required, Length(max: 100)]
    public string $alias;

    public StringMap $expand;

    #[Length(max: 5000)]
    public PostItemType $item_type;

    public StringMap $metadata;

    #[Required, Length(max: 100)]
    public string $name;
}
