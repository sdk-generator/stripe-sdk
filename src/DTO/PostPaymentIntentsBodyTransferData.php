<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class PostPaymentIntentsBodyTransferData extends DTO
{
    public int $amount;

    #[Length(max: 5000)]
    public string $description;

    #[Required]
    public string $destination;

    public string|stdClass $metadata;

    public PostPaymentIntentsBodyTransferDataPaymentData $payment_data;
}
