<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type42;

final class IssuingCardFraudWarning extends DTO
{
    public ?int $started_at;

    public ?Type42 $type;
}
