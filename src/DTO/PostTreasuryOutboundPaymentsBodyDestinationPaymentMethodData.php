<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\Type48;

final class PostTreasuryOutboundPaymentsBodyDestinationPaymentMethodData extends DTO
{
    public PostTreasuryOutboundPaymentsBodyDestinationPaymentMethodDataBillingDetails $billing_details;

    public string $financial_account;

    public StringMap $metadata;

    #[Required]
    public Type48 $type;

    public PostTreasuryOutboundPaymentsBodyDestinationPaymentMethodDataUsBankAccount $us_bank_account;
}
