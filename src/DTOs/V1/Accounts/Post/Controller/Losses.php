<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\Post\Controller;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\Accounts\Post\Controller\LossesPayments;

final class Losses extends DTO
{
    public LossesPayments $payments;
}
