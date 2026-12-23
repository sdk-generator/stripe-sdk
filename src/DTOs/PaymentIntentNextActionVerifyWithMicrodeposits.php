<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PaymentIntentNextActionVerifyWithMicrodepositsMicrodepositType;

final class PaymentIntentNextActionVerifyWithMicrodeposits extends DTO
{
    #[Required]
    public int $arrival_date;

    #[Required, Length(max: 5000)]
    public string $hosted_verification_url;

    public ?PaymentIntentNextActionVerifyWithMicrodepositsMicrodepositType $microdeposit_type;
}
