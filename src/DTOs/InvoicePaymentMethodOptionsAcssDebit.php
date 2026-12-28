<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\CheckoutAcssDebitPaymentMethodOptionsVerificationMethod;

final class InvoicePaymentMethodOptionsAcssDebit extends DTO
{
    public InvoicePaymentMethodOptionsAcssDebitMandateOptions $mandate_options;

    public CheckoutAcssDebitPaymentMethodOptionsVerificationMethod $verification_method;
}
