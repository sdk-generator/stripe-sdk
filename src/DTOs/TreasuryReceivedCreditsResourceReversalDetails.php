<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\RestrictedReason;

final class TreasuryReceivedCreditsResourceReversalDetails extends DTO
{
    public ?int $deadline;

    public ?RestrictedReason $restricted_reason;
}
