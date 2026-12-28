<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Models\DTO;

final class InsightsResourcesPaymentEvaluationMoneyMovementDetails extends DTO
{
    public ?InsightsResourcesPaymentEvaluationMoneyMovementCard $card;

    #[Wire('money_movement_type')]
    public const string MONEY_MOVEMENT_TYPE = 'card';
}
