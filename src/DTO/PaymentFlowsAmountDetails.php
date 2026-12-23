<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PaymentFlowsAmountDetails extends DTO
{
    public int $discount_amount;

    public PaymentFlowsAmountDetailsResourceError $error;

    public PaymentFlowsAmountDetailsLineItems $line_items;

    public PaymentFlowsAmountDetailsResourceShipping $shipping;

    public PaymentFlowsAmountDetailsResourceTax $tax;

    public PaymentFlowsAmountDetailsClientResourceTip $tip;
}
