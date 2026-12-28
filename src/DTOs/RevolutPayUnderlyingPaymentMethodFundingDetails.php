<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\AmazonPayUnderlyingPaymentMethodFundingDetailsType;

final class RevolutPayUnderlyingPaymentMethodFundingDetails extends DTO
{
    public PaymentMethodDetailsPassthroughCard $card;

    public ?AmazonPayUnderlyingPaymentMethodFundingDetailsType $type;
}
