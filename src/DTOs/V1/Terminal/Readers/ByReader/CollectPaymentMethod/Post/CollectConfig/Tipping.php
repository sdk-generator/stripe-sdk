<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Terminal\Readers\ByReader\CollectPaymentMethod\Post\CollectConfig;

use \SDKRuntime\Models\DTO;

final class Tipping extends DTO
{
    public int $amount_eligible;
}
