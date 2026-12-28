<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\ByInvoice\Post\PaymentSettings\PaymentMethodOptions\Pix;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\CheckoutPixPaymentMethodOptionsAmountIncludesIof;

final class Option1 extends DTO
{
    public CheckoutPixPaymentMethodOptionsAmountIncludesIof $amount_includes_iof;

    public int $expires_after_seconds;
}
