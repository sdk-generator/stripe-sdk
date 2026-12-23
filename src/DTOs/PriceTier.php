<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class PriceTier extends DTO
{
    public ?int $flat_amount;

    public ?string $flat_amount_decimal;

    public ?int $unit_amount;

    public ?string $unit_amount_decimal;

    public ?int $up_to;
}
