<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Reason7;

final class InvoicesResourceUncollectibleStatusDetails extends DTO
{
    public ?Reason7 $reason;
}
