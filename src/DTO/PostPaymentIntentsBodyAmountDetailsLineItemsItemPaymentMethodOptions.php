<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentIntentsBodyAmountDetailsLineItemsItemPaymentMethodOptions extends DTO
{
    public PostPaymentIntentsBodyAmountDetailsLineItemsItemPaymentMethodOptionsCard $card;

    public PostPaymentIntentsBodyAmountDetailsLineItemsItemPaymentMethodOptionsCardPresent $card_present;

    public PostPaymentIntentsBodyAmountDetailsLineItemsItemPaymentMethodOptionsKlarna $klarna;

    public PostPaymentIntentsBodyAmountDetailsLineItemsItemPaymentMethodOptionsPaypal $paypal;
}
