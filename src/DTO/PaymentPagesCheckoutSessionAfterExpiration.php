<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PaymentPagesCheckoutSessionAfterExpiration extends DTO
{
    public ?PaymentPagesCheckoutSessionAfterExpirationRecovery $recovery;
}
