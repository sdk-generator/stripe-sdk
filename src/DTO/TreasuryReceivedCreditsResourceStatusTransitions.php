<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class TreasuryReceivedCreditsResourceStatusTransitions extends DTO
{
    public ?int $posted_at;
}
