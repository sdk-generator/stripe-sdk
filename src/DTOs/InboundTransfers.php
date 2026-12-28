<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;

final class InboundTransfers extends DTO
{
    #[Required]
    public TreasurySharedResourceBillingDetails $billing_details;

    #[Wire('type')]
    public const string TYPE = 'us_bank_account';

    public InboundTransfersPaymentMethodDetailsUsBankAccount $us_bank_account;
}
