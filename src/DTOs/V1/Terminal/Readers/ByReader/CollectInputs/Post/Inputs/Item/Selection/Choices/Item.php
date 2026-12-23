<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Terminal\Readers\ByReader\CollectInputs\Post\Inputs\Item\Selection\Choices;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\Terminal\Readers\ByReader\CollectInputs\Post\Inputs\Item\Selection\Choices\ItemStyle;

final class Item extends DTO
{
    #[Required, Length(max: 50)]
    public string $id;

    public ItemStyle $style;

    #[Required, Length(max: 30)]
    public string $text;
}
