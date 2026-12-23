<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\InvoicePaymentMethodOptionsCardRequestThreeDSecure;

final class InvoicePaymentMethodOptionsCard extends DTO
{
    public InvoiceInstallmentsCard $installments;

    public ?InvoicePaymentMethodOptionsCardRequestThreeDSecure $request_three_d_secure;
}
