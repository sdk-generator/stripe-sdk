<?php

declare(strict_types=1);

namespace StripeSDK\DTOs;

/**
 * carrier_text_param
 */
final class TextDTOVariant1DTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\CarrierTextDTOVariant1\FooterBodyDTO $footer_body;
    public \StripeSDK\DTOs\CarrierTextDTOVariant1\FooterTitleDTO $footer_title;
    public \StripeSDK\DTOs\CarrierTextDTOVariant1\HeaderBodyDTO $header_body;
    public \StripeSDK\DTOs\CarrierTextDTOVariant1\HeaderTitleDTO $header_title;
}
