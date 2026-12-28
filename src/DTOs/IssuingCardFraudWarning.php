<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\IssuingCardFraudWarningType;

final class IssuingCardFraudWarning extends DTO
{
    public ?int $started_at;

    public ?IssuingCardFraudWarningType $type;
}
