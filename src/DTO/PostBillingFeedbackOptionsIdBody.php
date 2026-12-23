<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostBillingFeedbackOptionsIdBody extends DTO
{
    #[Length(max: 100)]
    public string $description;

    public StringMap $expand;
}
