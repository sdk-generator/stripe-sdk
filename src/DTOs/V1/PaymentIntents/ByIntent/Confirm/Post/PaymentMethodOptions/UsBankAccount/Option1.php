<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\UsBankAccount;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\UsBankAccount\Option1\{
    FinancialConnections, MandateOptions, Networks
};
use \StripeSDK\Enums\{SetupFutureUsage7, TransactionPurpose2, VerificationMethod};

final class Option1 extends DTO
{
    public FinancialConnections $financial_connections;

    public MandateOptions $mandate_options;

    public Networks $networks;

    public SetupFutureUsage7 $setup_future_usage;

    #[Length(max: 5000)]
    public string $target_date;

    public TransactionPurpose2 $transaction_purpose;

    public VerificationMethod $verification_method;
}
