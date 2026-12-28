<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Sources\BySource\Verify;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class Post extends DTO
{
    public StringMap $expand;

    #[Required]
    public StringMap $values;
}
