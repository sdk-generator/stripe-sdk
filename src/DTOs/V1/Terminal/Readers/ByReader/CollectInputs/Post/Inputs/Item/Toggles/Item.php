<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Terminal\Readers\ByReader\CollectInputs\Post\Inputs\Item\Toggles;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\DefaultValue;

final class Item extends DTO
{
    public DefaultValue $default_value;

    #[Length(max: 50)]
    public string $description;

    #[Length(max: 50)]
    public string $title;
}
