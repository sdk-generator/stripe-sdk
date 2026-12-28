<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Billing\Meters\Post;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class ValueSettings extends DTO
{
    #[Required, Length(max: 100)]
    public string $event_payload_key;
}
