<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\SetupIntentPaymentMethodOptionsUsBankAccountVerificationMethod;

final class SetupIntentPaymentMethodOptionsUsBankAccount extends DTO
{
    public LinkedAccountOptionsCommon $financial_connections;

    public PaymentMethodOptionsUsBankAccountMandateOptions $mandate_options;

    public SetupIntentPaymentMethodOptionsUsBankAccountVerificationMethod $verification_method;
}
