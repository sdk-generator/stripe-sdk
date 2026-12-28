<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Models\DTO;

final class PaymentIntentProcessing extends DTO
{
    public PaymentIntentCardProcessing $card;

    #[Wire('type')]
    public const string TYPE = 'card';
}
