<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\Post\Controller;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\Accounts\Post\Controller\FeesPayer;

final class Fees extends DTO
{
    public FeesPayer $payer;
}
