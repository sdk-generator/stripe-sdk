<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\VerificationMethod;

final class PostSetupIntentsIntentConfirmBodyPaymentMethodOptionsUsBankAccount extends DTO
{
    public PostSetupIntentsIntentConfirmBodyPaymentMethodOptionsUsBankAccountFinancialConnections $financial_connections;

    public PostSetupIntentsIntentConfirmBodyPaymentMethodOptionsUsBankAccountMandateOptions $mandate_options;

    public PostSetupIntentsIntentConfirmBodyPaymentMethodOptionsUsBankAccountNetworks $networks;

    public VerificationMethod $verification_method;
}
