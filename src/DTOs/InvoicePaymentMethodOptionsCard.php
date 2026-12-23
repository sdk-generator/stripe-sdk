<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\RequestThreeDSecure;

final class InvoicePaymentMethodOptionsCard extends DTO
{
    public InvoiceInstallmentsCard $installments;

    public ?RequestThreeDSecure $request_three_d_secure;
}
