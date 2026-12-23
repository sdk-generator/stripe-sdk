<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{SetupFutureUsage, TransactionPurpose, VerificationMethod};

final class PaymentIntentPaymentMethodOptionsUsBankAccount extends DTO
{
    public LinkedAccountOptionsCommon $financial_connections;

    public PaymentMethodOptionsUsBankAccountMandateOptions $mandate_options;

    public SetupFutureUsage $setup_future_usage;

    #[Length(max: 5000)]
    public string $target_date;

    public TransactionPurpose $transaction_purpose;

    public VerificationMethod $verification_method;
}
