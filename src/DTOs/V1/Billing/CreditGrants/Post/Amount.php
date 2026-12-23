<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Billing\CreditGrants\Post;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Billing\CreditGrants\Post\Amount\Monetary;

final class Amount extends DTO
{
    public Monetary $monetary;

    #[Wire('type')]
    public const string TYPE = 'monetary';
}
