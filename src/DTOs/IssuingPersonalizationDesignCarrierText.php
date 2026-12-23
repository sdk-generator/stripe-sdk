<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;

final class IssuingPersonalizationDesignCarrierText extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $footer_body;

    #[Length(max: 5000), NullableField]
    public ?string $footer_title;

    #[Length(max: 5000), NullableField]
    public ?string $header_body;

    #[Length(max: 5000), NullableField]
    public ?string $header_title;
}
