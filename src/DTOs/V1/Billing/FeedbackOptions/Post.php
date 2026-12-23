<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Billing\FeedbackOptions;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class Post extends DTO
{
    #[Required, Length(max: 100)]
    public string $description;

    public StringMap $expand;
}
