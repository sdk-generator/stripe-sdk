<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class IssuingTransactionFleetTaxData extends DTO
{
    public ?string $local_amount_decimal;

    public ?string $national_amount_decimal;
}
