<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Billing\Meters\Post;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;

final class CustomerMapping extends DTO
{
    #[Required, Length(max: 100)]
    public string $event_payload_key;

    #[Wire('type')]
    public const string TYPE = 'by_id';
}
