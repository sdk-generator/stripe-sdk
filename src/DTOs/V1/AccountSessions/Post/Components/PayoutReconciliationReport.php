<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\AccountSessions\Post\Components;

use \stdClass;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PayoutReconciliationReport extends DTO
{
    #[Required]
    public bool $enabled;

    public stdClass $features;
}
