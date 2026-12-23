<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\ItemType;

final class PostRadarValueListsBody extends DTO
{
    #[Required, Length(max: 100)]
    public string $alias;

    public StringMap $expand;

    #[Length(max: 5000)]
    public ItemType $item_type;

    public StringMap $metadata;

    #[Required, Length(max: 100)]
    public string $name;
}
