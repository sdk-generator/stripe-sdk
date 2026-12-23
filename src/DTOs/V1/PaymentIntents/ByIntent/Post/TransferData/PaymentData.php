<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\TransferData;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class PaymentData extends DTO
{
    #[Length(max: 5000)]
    public string $description;

    public string|stdClass $metadata;
}
