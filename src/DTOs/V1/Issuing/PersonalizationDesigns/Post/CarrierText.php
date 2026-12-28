<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Issuing\PersonalizationDesigns\Post;

use \SDKRuntime\Models\DTO;

final class CarrierText extends DTO
{
    public string $footer_body;

    public string $footer_title;

    public string $header_body;

    public string $header_title;
}
