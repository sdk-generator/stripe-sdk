<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Radar\PaymentEvaluations\Post\PaymentDetails;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Radar\PaymentEvaluations\Post\PaymentDetails\MoneyMovementDetails\Card;

final class MoneyMovementDetails extends DTO
{
    public Card $card;

    #[Wire('money_movement_type')]
    public const string MONEY_MOVEMENT_TYPE = 'card';
}
