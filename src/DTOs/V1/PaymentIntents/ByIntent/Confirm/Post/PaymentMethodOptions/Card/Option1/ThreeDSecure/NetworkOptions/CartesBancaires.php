<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Card\Option1\ThreeDSecure\NetworkOptions;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Card\Option1\ThreeDSecure\NetworkOptions\CartesBancairesCbAvalgo;

final class CartesBancaires extends DTO
{
    #[Required]
    public CartesBancairesCbAvalgo $cb_avalgo;

    #[Length(max: 4)]
    public string $cb_exemption;

    public int $cb_score;
}
