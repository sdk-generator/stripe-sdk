<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostTreasuryOutboundPaymentsBodyDestinationPaymentMethodOptions extends DTO
{
    public string|PostTreasuryOutboundPaymentsBodyDestinationPaymentMethodOptionsUsBankAccountOption1 $us_bank_account;
}
