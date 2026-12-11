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
    public \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\CustomText\AfterSubmitDTO|\SDKGenerator\Runtime\Clear $after_submit;
    public \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\CustomText\ShippingAddressDTO|\SDKGenerator\Runtime\Clear $shipping_address;
    public \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\CustomText\TextSubmitDTO|\SDKGenerator\Runtime\Clear $submit;
    public \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\CustomText\ServiceAcceptanceDTO|\SDKGenerator\Runtime\Clear $terms_of_service_acceptance;
}
