<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Models\DTO;

final class PostTreasuryOutboundTransfersBodyDestinationPaymentMethodData extends DTO
{
    public string $financial_account;

    #[Wire('type')]
    public const string TYPE = 'financial_account';
}
