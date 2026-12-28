<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\FinancialConnections\Accounts\ByAccount\Unsubscribe;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Collections\V1\FinancialConnections\Accounts\ByAccount\Unsubscribe\Post\Features;

final class Post extends DTO
{
    public StringMap $expand;

    #[Required]
    public Features $features;
}
