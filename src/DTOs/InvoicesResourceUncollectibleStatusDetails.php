<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\InvoicesResourceUncollectibleStatusDetailsReason;

final class InvoicesResourceUncollectibleStatusDetails extends DTO
{
    public ?InvoicesResourceUncollectibleStatusDetailsReason $reason;
}
