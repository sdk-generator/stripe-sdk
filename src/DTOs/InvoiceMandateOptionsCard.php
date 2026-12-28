<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\InvoiceMandateOptionsCardAmountType;

final class InvoiceMandateOptionsCard extends DTO
{
    public ?int $amount;

    public ?InvoiceMandateOptionsCardAmountType $amount_type;

    #[Length(max: 200), NullableField]
    public ?string $description;
}
