<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Checkout\Sessions\Post\CustomText\AfterSubmit\Option1;
use \StripeSDK\DTOs\V1\Checkout\Sessions\Post\CustomText\ShippingAddress\Option1 as Option12;
use \StripeSDK\DTOs\V1\Checkout\Sessions\Post\CustomText\Submit\Option1 as Option13;
use \StripeSDK\DTOs\V1\Checkout\Sessions\Post\CustomText\TermsOfServiceAcceptance\Option1 as Option14;

final class CustomText extends DTO
{
    public string|Option1 $after_submit;

    public string|Option12 $shipping_address;

    public string|Option13 $submit;

    public string|Option14 $terms_of_service_acceptance;
}
