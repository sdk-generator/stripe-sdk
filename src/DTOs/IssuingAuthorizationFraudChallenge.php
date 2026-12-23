<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{Status29, UndeliverableReason};

final class IssuingAuthorizationFraudChallenge extends DTO
{
    #[Wire('channel')]
    public const string CHANNEL = 'sms';

    #[Required]
    public Status29 $status;

    public ?UndeliverableReason $undeliverable_reason;
}
