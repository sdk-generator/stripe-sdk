<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\RequestThreeDSecure;

final class PostInvoicesBodyPaymentSettingsPaymentMethodOptionsCardOption1 extends DTO
{
    public PostInvoicesBodyPaymentSettingsPaymentMethodOptionsCardOption1Installments $installments;

    public RequestThreeDSecure $request_three_d_secure;
}
