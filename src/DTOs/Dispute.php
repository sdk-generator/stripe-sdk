<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{BalanceTransactionArray, StringMap};
use \StripeSDK\Collections\Dispute\EnhancedEligibilityTypes;
use \StripeSDK\Enums\DisputeStatus;

final class Dispute extends DTO
{
    #[Required]
    public int $amount;

    #[Required]
    public BalanceTransactionArray $balance_transactions;

    #[Required]
    public string|Charge $charge;

    #[Required]
    public int $created;

    #[Required]
    public string $currency;

    #[Required]
    public EnhancedEligibilityTypes $enhanced_eligibility_types;

    #[Required]
    public DisputeEvidence $evidence;

    #[Required]
    public DisputeEvidenceDetails $evidence_details;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required]
    public bool $is_charge_refundable;

    #[Required]
    public bool $livemode;

    #[Required]
    public StringMap $metadata;

    #[Wire('object')]
    public const string OBJECT = 'dispute';

    public string|PaymentIntent|null $payment_intent;

    public DisputePaymentMethodDetails $payment_method_details;

    #[Required, Length(max: 5000)]
    public string $reason;

    #[Required]
    public DisputeStatus $status;
}
