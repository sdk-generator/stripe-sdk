<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Issuing\PersonalizationDesigns\Post;

/**
 * carrier_text_param
 *
 * Hash containing carrier text, for use with physical bundles that support carrier text.
 */
final class CarrierTextDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\Issuing\PersonalizationDesigns\Post\CarrierText\FooterBodyDTO $footer_body;
    public \StripeSDK\DTOs\V1\Issuing\PersonalizationDesigns\Post\CarrierText\FooterTitleDTO $footer_title;
    public \StripeSDK\DTOs\V1\Issuing\PersonalizationDesigns\Post\CarrierText\HeaderBodyDTO $header_body;
    public \StripeSDK\DTOs\V1\Issuing\PersonalizationDesigns\Post\CarrierText\HeaderTitleDTO $header_title;
}
