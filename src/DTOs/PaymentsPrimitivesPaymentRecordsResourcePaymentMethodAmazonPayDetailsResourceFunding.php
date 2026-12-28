<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\AmazonPayUnderlyingPaymentMethodFundingDetailsType;

final class PaymentsPrimitivesPaymentRecordsResourcePaymentMethodAmazonPayDetailsResourceFunding extends DTO
{
    public PaymentsPrimitivesPaymentRecordsResourcePaymentMethodAmazonPayDetailsResourceFundingResourceFundingCard $card;

    public ?AmazonPayUnderlyingPaymentMethodFundingDetailsType $type;
}
