<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\CheckoutPixPaymentMethodOptionsAmountIncludesIof;

final class InvoicePaymentMethodOptionsPix extends DTO
{
    public ?CheckoutPixPaymentMethodOptionsAmountIncludesIof $amount_includes_iof;

    public int $expires_after_seconds;
}
