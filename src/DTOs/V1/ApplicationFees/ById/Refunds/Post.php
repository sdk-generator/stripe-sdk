<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\ApplicationFees\ById\Refunds;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class Post extends DTO
{
    public int $amount;

    public StringMap $expand;

    public StringMap $metadata;
}
