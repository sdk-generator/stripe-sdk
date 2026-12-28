<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class CustomUnitAmount extends DTO
{
    public ?int $maximum;

    public ?int $minimum;

    public ?int $preset;
}
