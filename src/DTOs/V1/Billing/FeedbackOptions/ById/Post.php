<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Billing\FeedbackOptions\ById;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class Post extends DTO
{
    #[Length(max: 100)]
    public string $description;

    public StringMap $expand;
}
