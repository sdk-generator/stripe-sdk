<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Models\DTO;

final class PostRadarPaymentEvaluationsBodyPaymentDetailsMoneyMovementDetails extends DTO
{
    public PostRadarPaymentEvaluationsBodyPaymentDetailsMoneyMovementDetailsCard $card;

    #[Wire('money_movement_type')]
    public const string MONEY_MOVEMENT_TYPE = 'card';
}
