<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class TreasuryReceivedCreditsResourceStatusTransitions extends DTO
{
    public ?int $posted_at;
}
