<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class FeedbackOptionsStatusTransitions extends DTO
{
    public ?int $deactivated_at;
}
