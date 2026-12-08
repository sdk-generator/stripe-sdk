<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post;

/**
 * custom_text_param
 *
 * Display additional text for your customers using custom text. You can't set this parameter if `ui_mode` is `elements`.
 */
final class CustomTextDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\CustomText\AfterSubmitDTO $after_submit;
    public \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\CustomText\ShippingAddressDTO $shipping_address;
    public \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\CustomText\TextSubmitDTO $submit;
    public \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\CustomText\ServiceAcceptanceDTO $terms_of_service_acceptance;
}
