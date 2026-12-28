<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class IssuingTransactionFleetNonFuelPriceData extends DTO
{
    public ?string $gross_amount_decimal;
}
