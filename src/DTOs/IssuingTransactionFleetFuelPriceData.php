<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class IssuingTransactionFleetFuelPriceData extends DTO
{
    public ?string $gross_amount_decimal;
}
