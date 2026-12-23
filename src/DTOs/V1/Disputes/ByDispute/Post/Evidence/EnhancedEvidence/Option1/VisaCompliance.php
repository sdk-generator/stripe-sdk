<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Disputes\ByDispute\Post\Evidence\EnhancedEvidence\Option1;

use \SDKRuntime\Models\DTO;

final class VisaCompliance extends DTO
{
    public bool $fee_acknowledged;
}
