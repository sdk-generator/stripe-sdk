<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\ByInvoice\Post\PaymentSettings\PaymentMethodOptions\Pix;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\Invoices\ByInvoice\Post\PaymentSettings\PaymentMethodOptions\Pix\Option1AmountIncludesIof;

final class Option1 extends DTO
{
    public Option1AmountIncludesIof $amount_includes_iof;

    public int $expires_after_seconds;
}
