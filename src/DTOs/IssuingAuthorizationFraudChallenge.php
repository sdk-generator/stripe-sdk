<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{IssuingAuthorizationFraudChallengeStatus, IssuingAuthorizationFraudChallengeUndeliverableReason};

final class IssuingAuthorizationFraudChallenge extends DTO
{
    #[Wire('channel')]
    public const string CHANNEL = 'sms';

    #[Required]
    public IssuingAuthorizationFraudChallengeStatus $status;

    public ?IssuingAuthorizationFraudChallengeUndeliverableReason $undeliverable_reason;
}
