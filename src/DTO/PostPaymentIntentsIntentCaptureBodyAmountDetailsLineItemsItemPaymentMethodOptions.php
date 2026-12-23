<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentIntentsIntentCaptureBodyAmountDetailsLineItemsItemPaymentMethodOptions extends DTO
{
    public PostPaymentIntentsIntentCaptureBodyAmountDetailsLineItemsItemPaymentMethodOptionsCard $card;

    public PostPaymentIntentsIntentCaptureBodyAmountDetailsLineItemsItemPaymentMethodOptionsCardPresent $card_present;

    public PostPaymentIntentsIntentCaptureBodyAmountDetailsLineItemsItemPaymentMethodOptionsKlarna $klarna;

    public PostPaymentIntentsIntentCaptureBodyAmountDetailsLineItemsItemPaymentMethodOptionsPaypal $paypal;
}
