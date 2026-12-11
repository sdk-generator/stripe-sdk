<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\IncrementAuthorization\Post\AmountDetails\LineItemsItem;

/**
 * amount_details_line_item_payment_method_options_param
 */
final class MethodOptionsDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\IncrementAuthorization\Post\AmountDetails\LineItemsItem\PaymentMethodOptions\OptionsCardDTO $card;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\IncrementAuthorization\Post\AmountDetails\LineItemsItem\PaymentMethodOptions\CardPresentDTO $card_present;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\IncrementAuthorization\Post\AmountDetails\LineItemsItem\PaymentMethodOptions\OptionsKlarnaDTO $klarna;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\IncrementAuthorization\Post\AmountDetails\LineItemsItem\PaymentMethodOptions\OptionsPaypalDTO $paypal;
}
