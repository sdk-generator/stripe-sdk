<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostBillingFeedbackOptionsBody extends DTO
{
    #[Required, Length(max: 100)]
    public string $description;

    public StringMap $expand;
}
