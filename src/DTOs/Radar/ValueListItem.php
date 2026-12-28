<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\Radar;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;

final class ValueListItem extends DTO
{
    #[Required]
    public int $created;

    #[Required, Length(max: 5000)]
    public string $created_by;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required]
    public bool $livemode;

    #[Wire('object')]
    public const string OBJECT = 'radar.value_list_item';

    #[Required, Length(max: 5000)]
    public string $value;

    #[Required, Length(max: 5000)]
    public string $value_list;
}
