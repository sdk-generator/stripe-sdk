<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\PaymentFlowsAmountDetails\LineItems;

final class PaymentFlowsAmountDetails extends DTO
{
    public int $discount_amount;

    public PaymentFlowsAmountDetailsResourceError $error;

    public LineItems $line_items;

    public PaymentFlowsAmountDetailsResourceShipping $shipping;

    public PaymentFlowsAmountDetailsResourceTax $tax;

    public PaymentFlowsAmountDetailsClientResourceTip $tip;
}
