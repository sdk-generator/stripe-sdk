<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Terminal\Readers\ByReader\CollectInputs\Post\Inputs\Item\Selection\Choices;

enum ItemStyle: string
{
    case Primary = 'primary';
    case Secondary = 'secondary';
}
