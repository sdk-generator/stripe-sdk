<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Capture\Post;

use \SDKRuntime\Models\DTO;

final class TransferData extends DTO
{
    public int $amount;
}
