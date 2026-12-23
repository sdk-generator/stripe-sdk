<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentIntentsIntentBodyAmountDetailsOption1LineItemsListItemPaymentMethodOptions extends DTO
{
    public PostPaymentIntentsIntentBodyAmountDetailsOption1LineItemsListItemPaymentMethodOptionsCard $card;

    public PostPaymentIntentsIntentBodyAmountDetailsOption1LineItemsListItemPaymentMethodOptionsCardPresent $card_present;

    public PostPaymentIntentsIntentBodyAmountDetailsOption1LineItemsListItemPaymentMethodOptionsKlarna $klarna;

    public PostPaymentIntentsIntentBodyAmountDetailsOption1LineItemsListItemPaymentMethodOptionsPaypal $paypal;
}
