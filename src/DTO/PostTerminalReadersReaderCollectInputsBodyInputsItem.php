<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostTerminalReadersReaderCollectInputsBodyInputsItemToggles;
use \StripeSDK\Enums\Type84;

final class PostTerminalReadersReaderCollectInputsBodyInputsItem extends DTO
{
    #[Required]
    public PostTerminalReadersReaderCollectInputsBodyInputsItemCustomText $custom_text;

    public bool $required;

    public PostTerminalReadersReaderCollectInputsBodyInputsItemSelection $selection;

    public PostTerminalReadersReaderCollectInputsBodyInputsItemToggles $toggles;

    #[Required]
    public Type84 $type;
}
