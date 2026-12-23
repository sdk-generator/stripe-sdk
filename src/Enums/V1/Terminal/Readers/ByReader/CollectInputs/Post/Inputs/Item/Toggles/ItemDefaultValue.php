<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Terminal\Readers\ByReader\CollectInputs\Post\Inputs\Item\Toggles;

enum ItemDefaultValue: string
{
    case Disabled = 'disabled';
    case Enabled = 'enabled';
}
