<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class TransferData extends DTO
{
    public int $amount;

    #[Length(max: 5000)]
    public string $description;

    #[Required]
    public string|Account $destination;

    public StringMap $metadata;

    public PaymentData $payment_data;
}
