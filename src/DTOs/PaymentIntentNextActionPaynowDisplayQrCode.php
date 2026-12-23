<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;

final class PaymentIntentNextActionPaynowDisplayQrCode extends DTO
{
    #[Required, Length(max: 5000)]
    public string $data;

    #[Length(max: 5000), NullableField]
    public ?string $hosted_instructions_url;

    #[Required, Length(max: 5000)]
    public string $image_url_png;

    #[Required, Length(max: 5000)]
    public string $image_url_svg;
}
