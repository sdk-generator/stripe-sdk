<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Billing\MeterEventAdjustments\Post;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class Cancel extends DTO
{
    #[Length(max: 100)]
    public string $identifier;
}
