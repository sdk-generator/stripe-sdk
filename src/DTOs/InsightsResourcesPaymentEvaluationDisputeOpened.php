<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Reason3;

final class InsightsResourcesPaymentEvaluationDisputeOpened extends DTO
{
    #[Required]
    public int $amount;

    #[Required]
    public string $currency;

    #[Required]
    public Reason3 $reason;
}
