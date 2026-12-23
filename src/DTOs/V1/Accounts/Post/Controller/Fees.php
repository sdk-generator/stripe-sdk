<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\Post\Controller;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Payer2;

final class Fees extends DTO
{
    public Payer2 $payer;
}
