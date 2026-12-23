<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostTerminalReadersReaderCollectInputsBodyInputsItemSelectionChoices;

final class PostTerminalReadersReaderCollectInputsBodyInputsItemSelection extends DTO
{
    #[Required]
    public PostTerminalReadersReaderCollectInputsBodyInputsItemSelectionChoices $choices;
}
