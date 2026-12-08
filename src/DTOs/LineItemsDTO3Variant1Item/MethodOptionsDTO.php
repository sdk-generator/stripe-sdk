<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\LineItemsDTO3Variant1Item;

/**
 * amount_details_line_item_payment_method_options_param
 */
final class MethodOptionsDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\LineItemsDTO3Variant1Item\PaymentMethodOptions\OptionsCardDTO $card;
    public \StripeSDK\DTOs\LineItemsDTO3Variant1Item\PaymentMethodOptions\CardPresentDTO $card_present;
    public \StripeSDK\DTOs\LineItemsDTO3Variant1Item\PaymentMethodOptions\OptionsKlarnaDTO $klarna;
    public \StripeSDK\DTOs\LineItemsDTO3Variant1Item\PaymentMethodOptions\OptionsPaypalDTO $paypal;
}
