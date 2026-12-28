<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\CheckoutCardPaymentMethodOptionsRequestThreeDSecure;

final class InvoicePaymentMethodOptionsCard extends DTO
{
    public InvoiceInstallmentsCard $installments;

    public ?CheckoutCardPaymentMethodOptionsRequestThreeDSecure $request_three_d_secure;
}
