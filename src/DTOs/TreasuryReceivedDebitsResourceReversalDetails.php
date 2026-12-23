<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\TreasuryReceivedDebitsResourceReversalDetailsRestrictedReason;

final class TreasuryReceivedDebitsResourceReversalDetails extends DTO
{
    public ?int $deadline;

    public ?TreasuryReceivedDebitsResourceReversalDetailsRestrictedReason $restricted_reason;
}
