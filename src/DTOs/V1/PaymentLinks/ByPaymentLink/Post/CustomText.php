<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\CustomText\AfterSubmit\Option1;
use \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\CustomText\ShippingAddress\Option1 as ShippingAddressOption1;
use \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\CustomText\Submit\Option1 as SubmitOption1;
use \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\CustomText\TermsOfServiceAcceptance\Option1 as TermsOfServiceAcceptanceOption1;

final class CustomText extends DTO
{
    public string|Option1 $after_submit;

    public string|ShippingAddressOption1 $shipping_address;

    public string|SubmitOption1 $submit;

    public string|TermsOfServiceAcceptanceOption1 $terms_of_service_acceptance;
}
