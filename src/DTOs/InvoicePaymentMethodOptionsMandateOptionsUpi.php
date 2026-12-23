<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\InvoicePaymentMethodOptionsMandateOptionsUpiAmountType;

final class InvoicePaymentMethodOptionsMandateOptionsUpi extends DTO
{
    public ?int $amount;

    public ?InvoicePaymentMethodOptionsMandateOptionsUpiAmountType $amount_type;

    #[Length(max: 20), NullableField]
    public ?string $description;

    public ?int $end_date;
}
