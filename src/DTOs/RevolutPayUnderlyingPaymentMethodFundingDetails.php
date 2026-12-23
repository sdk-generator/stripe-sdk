<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\RevolutPayUnderlyingPaymentMethodFundingDetailsType;

final class RevolutPayUnderlyingPaymentMethodFundingDetails extends DTO
{
    public PaymentMethodDetailsPassthroughCard $card;

    public ?RevolutPayUnderlyingPaymentMethodFundingDetailsType $type;
}
