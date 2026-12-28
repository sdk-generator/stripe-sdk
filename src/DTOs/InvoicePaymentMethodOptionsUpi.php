<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class InvoicePaymentMethodOptionsUpi extends DTO
{
    public InvoicePaymentMethodOptionsMandateOptionsUpi $mandate_options;
}
