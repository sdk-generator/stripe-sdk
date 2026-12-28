<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TestHelpers\TestClocks\ByTestClock\Advance;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class Post extends DTO
{
    public StringMap $expand;

    #[Required]
    public int $frozen_time;
}
