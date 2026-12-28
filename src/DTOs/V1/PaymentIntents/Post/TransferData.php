<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\Post;

use \stdClass;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\PaymentIntents\Post\TransferData\PaymentData;

final class TransferData extends DTO
{
    public int $amount;

    #[Length(max: 5000)]
    public string $description;

    #[Required]
    public string $destination;

    public string|stdClass $metadata;

    public PaymentData $payment_data;
}
