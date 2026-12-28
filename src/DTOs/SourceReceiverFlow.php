<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;

final class SourceReceiverFlow extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $address;

    #[Required]
    public int $amount_charged;

    #[Required]
    public int $amount_received;

    #[Required]
    public int $amount_returned;

    #[Required, Length(max: 5000)]
    public string $refund_attributes_method;

    #[Required, Length(max: 5000)]
    public string $refund_attributes_status;
}
