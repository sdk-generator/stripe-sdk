<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class InsightsResourcesPaymentEvaluationSucceeded extends DTO
{
    public InsightsResourcesPaymentEvaluationSucceededCard $card;
}
