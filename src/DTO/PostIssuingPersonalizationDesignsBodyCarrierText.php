<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostIssuingPersonalizationDesignsBodyCarrierText extends DTO
{
    public string $footer_body;

    public string $footer_title;

    public string $header_body;

    public string $header_title;
}
