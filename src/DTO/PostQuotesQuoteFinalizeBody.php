<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostQuotesQuoteFinalizeBody extends DTO
{
    public StringMap $expand;

    public int $expires_at;
}
