<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Checkout\Sessions\Post\AfterExpiration\Recovery;

final class AfterExpiration extends DTO
{
    public Recovery $recovery;
}
