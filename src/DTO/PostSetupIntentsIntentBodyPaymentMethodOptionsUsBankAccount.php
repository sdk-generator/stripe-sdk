<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\VerificationMethod;

final class PostSetupIntentsIntentBodyPaymentMethodOptionsUsBankAccount extends DTO
{
    public PostSetupIntentsIntentBodyPaymentMethodOptionsUsBankAccountFinancialConnections $financial_connections;

    public PostSetupIntentsIntentBodyPaymentMethodOptionsUsBankAccountMandateOptions $mandate_options;

    public PostSetupIntentsIntentBodyPaymentMethodOptionsUsBankAccountNetworks $networks;

    public VerificationMethod $verification_method;
}
