<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\AmazonPayUnderlyingPaymentMethodFundingDetailsType;

final class AmazonPayUnderlyingPaymentMethodFundingDetails extends DTO
{
    public PaymentMethodDetailsPassthroughCard $card;

    public ?AmazonPayUnderlyingPaymentMethodFundingDetailsType $type;
}
