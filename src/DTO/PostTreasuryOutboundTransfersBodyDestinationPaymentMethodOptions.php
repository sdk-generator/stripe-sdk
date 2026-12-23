<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostTreasuryOutboundTransfersBodyDestinationPaymentMethodOptions extends DTO
{
    public string|PostTreasuryOutboundTransfersBodyDestinationPaymentMethodOptionsUsBankAccountOption1 $us_bank_account;
}
