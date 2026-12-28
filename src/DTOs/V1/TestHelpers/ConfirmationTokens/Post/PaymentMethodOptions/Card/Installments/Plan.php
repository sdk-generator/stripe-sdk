<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodOptions\Card\Installments;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{PaymentMethodDetailsCardInstallmentsPlanInterval, PaymentMethodDetailsCardInstallmentsPlanType};

final class Plan extends DTO
{
    public int $count;

    public PaymentMethodDetailsCardInstallmentsPlanInterval $interval;

    #[Required]
    public PaymentMethodDetailsCardInstallmentsPlanType $type;
}
