<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class TreasuryReceivedDebitsResourceStatusTransitions extends DTO
{
    public ?int $completed_at;
}
