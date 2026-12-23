<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class PaymentIntentNextActionKlarnaDisplayQrCode extends DTO
{
    #[Required, Length(max: 5000)]
    public string $data;

    public ?int $expires_at;

    #[Required, Length(max: 5000)]
    public string $image_url_png;

    #[Required, Length(max: 5000)]
    public string $image_url_svg;
}
