<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\VerificationMethod;

final class InvoicePaymentMethodOptionsUsBankAccount extends DTO
{
    public InvoicePaymentMethodOptionsUsBankAccountLinkedAccountOptions $financial_connections;

    public VerificationMethod $verification_method;
}
