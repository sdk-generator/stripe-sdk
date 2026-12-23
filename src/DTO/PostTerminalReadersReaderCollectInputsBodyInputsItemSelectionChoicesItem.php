<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Style;

final class PostTerminalReadersReaderCollectInputsBodyInputsItemSelectionChoicesItem extends DTO
{
    #[Required, Length(max: 50)]
    public string $id;

    public Style $style;

    #[Required, Length(max: 30)]
    public string $text;
}
