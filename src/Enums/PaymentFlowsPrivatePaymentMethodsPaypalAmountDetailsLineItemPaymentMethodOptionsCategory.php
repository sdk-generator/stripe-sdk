<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum PaymentFlowsPrivatePaymentMethodsPaypalAmountDetailsLineItemPaymentMethodOptionsCategory: string
{
    case DigitalGoods = 'digital_goods';
    case Donation = 'donation';
    case PhysicalGoods = 'physical_goods';
}
