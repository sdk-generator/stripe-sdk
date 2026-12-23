<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class InvoicePaymentMethodOptionsPayto extends DTO
{
    public InvoiceMandateOptionsPayto $mandate_options;
}
