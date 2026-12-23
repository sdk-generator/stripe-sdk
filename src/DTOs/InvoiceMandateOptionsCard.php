<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\AmountType;

final class InvoiceMandateOptionsCard extends DTO
{
    public ?int $amount;

    public ?AmountType $amount_type;

    #[Length(max: 200), NullableField]
    public ?string $description;
}
