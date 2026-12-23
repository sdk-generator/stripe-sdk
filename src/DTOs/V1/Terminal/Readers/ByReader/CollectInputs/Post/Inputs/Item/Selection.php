<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Terminal\Readers\ByReader\CollectInputs\Post\Inputs\Item;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostTerminalReadersReaderCollectInputsBodyInputsItemSelectionChoices;

final class Selection extends DTO
{
    #[Required]
    public PostTerminalReadersReaderCollectInputsBodyInputsItemSelectionChoices $choices;
}
