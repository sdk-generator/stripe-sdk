<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Terminal\Readers\ByReader\CollectInputs\Post\Inputs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostTerminalReadersReaderCollectInputsBodyInputsItemToggles;
use \StripeSDK\DTOs\V1\Terminal\Readers\ByReader\CollectInputs\Post\Inputs\Item\{CustomText, Selection};
use \StripeSDK\Enums\V1\Terminal\Readers\ByReader\CollectInputs\Post\Inputs\ItemType;

final class Item extends DTO
{
    #[Required]
    public CustomText $custom_text;

    public bool $required;

    public Selection $selection;

    public PostTerminalReadersReaderCollectInputsBodyInputsItemToggles $toggles;

    #[Required]
    public ItemType $type;
}
