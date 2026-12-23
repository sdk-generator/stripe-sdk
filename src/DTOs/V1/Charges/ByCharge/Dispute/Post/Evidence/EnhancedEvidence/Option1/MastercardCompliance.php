<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Charges\ByCharge\Dispute\Post\Evidence\EnhancedEvidence\Option1;

use \SDKRuntime\Models\DTO;

final class MastercardCompliance extends DTO
{
    public bool $fee_acknowledged;
}
