<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\ApplicationFees\ById\Refund;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class Post extends DTO
{
    public int $amount;

    #[Length(max: 5000)]
    public string $directive;

    public StringMap $expand;
}
