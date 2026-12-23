<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\Radar;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\Radar\ValueList\ListItems;
use \StripeSDK\Enums\Radar\ValueListItemType;

final class ValueList extends DTO
{
    #[Required, Length(max: 5000)]
    public string $alias;

    #[Required]
    public int $created;

    #[Required, Length(max: 5000)]
    public string $created_by;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required]
    public ValueListItemType $item_type;

    #[Required]
    public ListItems $list_items;

    #[Required]
    public bool $livemode;

    #[Required]
    public StringMap $metadata;

    #[Required, Length(max: 5000)]
    public string $name;

    #[Wire('object')]
    public const string OBJECT = 'radar.value_list';
}
