<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Transfers\ById\Reversals;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class Post extends DTO
{
    public int $amount;

    #[Length(max: 5000)]
    public string $description;

    public StringMap $expand;

    public string|stdClass $metadata;

    public bool $refund_application_fee;
}
