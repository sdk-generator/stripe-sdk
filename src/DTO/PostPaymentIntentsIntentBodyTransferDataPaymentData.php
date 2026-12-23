<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class PostPaymentIntentsIntentBodyTransferDataPaymentData extends DTO
{
    #[Length(max: 5000)]
    public string $description;

    public string|stdClass $metadata;
}
