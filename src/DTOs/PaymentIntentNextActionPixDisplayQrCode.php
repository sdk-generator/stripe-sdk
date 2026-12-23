<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class PaymentIntentNextActionPixDisplayQrCode extends DTO
{
    #[Length(max: 5000)]
    public string $data;

    public int $expires_at;

    #[Length(max: 5000)]
    public string $hosted_instructions_url;

    #[Length(max: 5000)]
    public string $image_url_png;

    #[Length(max: 5000)]
    public string $image_url_svg;
}
