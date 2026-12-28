<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\SubscriptionData;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class TransferData extends DTO
{
    public float $amount_percent;

    #[Required]
    public string $destination;
}
