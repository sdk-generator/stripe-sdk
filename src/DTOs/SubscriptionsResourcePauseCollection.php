<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Behavior;

final class SubscriptionsResourcePauseCollection extends DTO
{
    #[Required]
    public Behavior $behavior;

    public ?int $resumes_at;
}
