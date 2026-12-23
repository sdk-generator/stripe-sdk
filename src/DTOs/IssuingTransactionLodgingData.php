<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class IssuingTransactionLodgingData extends DTO
{
    public ?int $check_in_at;

    public ?int $nights;
}
