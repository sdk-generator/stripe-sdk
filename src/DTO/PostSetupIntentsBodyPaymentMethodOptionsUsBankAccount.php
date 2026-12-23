<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\VerificationMethod;

final class PostSetupIntentsBodyPaymentMethodOptionsUsBankAccount extends DTO
{
    public PostSetupIntentsBodyPaymentMethodOptionsUsBankAccountFinancialConnections $financial_connections;

    public PostSetupIntentsBodyPaymentMethodOptionsUsBankAccountMandateOptions $mandate_options;

    public PostSetupIntentsBodyPaymentMethodOptionsUsBankAccountNetworks $networks;

    public VerificationMethod $verification_method;
}
