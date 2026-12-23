<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class CardGeneratedFromPaymentMethodDetails extends DTO
{
    public PaymentMethodDetailsCardPresent $card_present;

    #[Required, Length(max: 5000)]
    public string $type;
}
