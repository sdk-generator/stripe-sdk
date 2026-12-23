<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\InvoicePaymentMethodOptionsUsBankAccountVerificationMethod;

final class InvoicePaymentMethodOptionsUsBankAccount extends DTO
{
    public InvoicePaymentMethodOptionsUsBankAccountLinkedAccountOptions $financial_connections;

    public InvoicePaymentMethodOptionsUsBankAccountVerificationMethod $verification_method;
}
