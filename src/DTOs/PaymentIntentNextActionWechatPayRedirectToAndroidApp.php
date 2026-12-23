<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class PaymentIntentNextActionWechatPayRedirectToAndroidApp extends DTO
{
    #[Required, Length(max: 5000)]
    public string $app_id;

    #[Required, Length(max: 5000)]
    public string $nonce_str;

    #[Required, Length(max: 5000)]
    public string $package;

    #[Required, Length(max: 5000)]
    public string $partner_id;

    #[Required, Length(max: 5000)]
    public string $prepay_id;

    #[Required, Length(max: 5000)]
    public string $sign;

    #[Required, Length(max: 5000)]
    public string $timestamp;
}
