<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{AmountType, Purpose2};

final class InvoiceMandateOptionsPayto extends DTO
{
    public ?int $amount;

    public ?AmountType $amount_type;

    public ?Purpose2 $purpose;
}
