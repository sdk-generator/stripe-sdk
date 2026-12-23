<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\InvoicePaymentMethodOptionsPixAmountIncludesIof;

final class InvoicePaymentMethodOptionsPix extends DTO
{
    public ?InvoicePaymentMethodOptionsPixAmountIncludesIof $amount_includes_iof;

    public int $expires_after_seconds;
}
