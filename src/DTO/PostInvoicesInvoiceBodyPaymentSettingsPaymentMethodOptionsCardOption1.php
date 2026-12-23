<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\RequestThreeDSecure;

final class PostInvoicesInvoiceBodyPaymentSettingsPaymentMethodOptionsCardOption1 extends DTO
{
    public PostInvoicesInvoiceBodyPaymentSettingsPaymentMethodOptionsCardOption1Installments $installments;

    public RequestThreeDSecure $request_three_d_secure;
}
