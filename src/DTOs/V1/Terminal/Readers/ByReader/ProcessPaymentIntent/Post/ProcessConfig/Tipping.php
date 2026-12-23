<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Terminal\Readers\ByReader\ProcessPaymentIntent\Post\ProcessConfig;

use \SDKRuntime\Models\DTO;

final class Tipping extends DTO
{
    public int $amount_eligible;
}
