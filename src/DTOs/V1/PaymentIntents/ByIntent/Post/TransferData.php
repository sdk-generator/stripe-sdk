<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\TransferData\PaymentData;

final class TransferData extends DTO
{
    public int $amount;

    #[Length(max: 5000)]
    public string $description;

    public string|stdClass $metadata;

    public PaymentData $payment_data;
}
