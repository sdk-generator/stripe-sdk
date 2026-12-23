<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\Status57;

final class PostIssuingTokensTokenBody extends DTO
{
    public StringMap $expand;

    #[Required]
    public Status57 $status;
}
