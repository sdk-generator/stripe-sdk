<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\AmountIncludesIof;

final class PostInvoicesInvoiceBodyPaymentSettingsPaymentMethodOptionsPixOption1 extends DTO
{
    public AmountIncludesIof $amount_includes_iof;

    public int $expires_after_seconds;
}
