<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{SetupFutureUsage7, TransactionPurpose2, VerificationMethod};

final class PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsUsBankAccountOption1 extends DTO
{
    public PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsUsBankAccountOption1FinancialConnections $financial_connections;

    public PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsUsBankAccountOption1MandateOptions $mandate_options;

    public PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsUsBankAccountOption1Networks $networks;

    public SetupFutureUsage7 $setup_future_usage;

    #[Length(max: 5000)]
    public string $target_date;

    public TransactionPurpose2 $transaction_purpose;

    public VerificationMethod $verification_method;
}
