<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TestHelpers\Terminal\Readers\ByReader\TimeoutInputCollection;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class Post extends DTO
{
    public StringMap $expand;
}
