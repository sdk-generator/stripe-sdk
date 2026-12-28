<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;

final class OutboundTransfersPaymentMethodDetailsFinancialAccount extends DTO
{
    #[Required, Length(max: 5000)]
    public string $id;

    #[Wire('network')]
    public const string NETWORK = 'stripe';
}
