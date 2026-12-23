<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Tokens\Post\Card\Option1;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Preferred;

final class Networks extends DTO
{
    public Preferred $preferred;
}
