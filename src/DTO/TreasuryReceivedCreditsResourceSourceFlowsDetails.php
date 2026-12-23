<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type92;

final class TreasuryReceivedCreditsResourceSourceFlowsDetails extends DTO
{
    public TreasuryCreditReversal $credit_reversal;

    public TreasuryOutboundPayment $outbound_payment;

    public TreasuryOutboundTransfer $outbound_transfer;

    public Payout $payout;

    #[Required]
    public Type92 $type;
}
