<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Terminal\Readers\ByReader\CollectInputs\Post\Inputs\Item\Toggles;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\Terminal\Readers\ByReader\CollectInputs\Post\Inputs\Item\Toggles\ItemDefaultValue;

final class Item extends DTO
{
    public ItemDefaultValue $default_value;

    #[Length(max: 50)]
    public string $description;

    #[Length(max: 50)]
    public string $title;
}
