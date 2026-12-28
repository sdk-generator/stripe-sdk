<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\TreasuryReceivedCreditsResourceReversalDetailsRestrictedReason;

final class TreasuryReceivedDebitsResourceReversalDetails extends DTO
{
    public ?int $deadline;

    public ?TreasuryReceivedCreditsResourceReversalDetailsRestrictedReason $restricted_reason;
}
