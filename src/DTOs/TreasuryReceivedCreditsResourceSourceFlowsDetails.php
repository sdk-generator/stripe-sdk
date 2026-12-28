<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\Treasury\{CreditReversal, OutboundPayment, OutboundTransfer};
use \StripeSDK\Enums\TreasuryReceivedCreditsResourceSourceFlowsDetailsType;

final class TreasuryReceivedCreditsResourceSourceFlowsDetails extends DTO
{
    public CreditReversal $credit_reversal;

    public OutboundPayment $outbound_payment;

    public OutboundTransfer $outbound_transfer;

    public Payout $payout;

    #[Required]
    public TreasuryReceivedCreditsResourceSourceFlowsDetailsType $type;
}
