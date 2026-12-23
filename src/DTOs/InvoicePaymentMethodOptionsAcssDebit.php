<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\VerificationMethod;

final class InvoicePaymentMethodOptionsAcssDebit extends DTO
{
    public InvoicePaymentMethodOptionsAcssDebitMandateOptions $mandate_options;

    public VerificationMethod $verification_method;
}
