<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\TestHelpers\Terminal\Readers\ByReader\SucceedInputCollection;

enum PostSkipNonRequiredInputs: string
{
    case All = 'all';
    case None = 'none';
}
