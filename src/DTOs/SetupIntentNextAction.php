<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \stdClass;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\ValueMap;

final class SetupIntentNextAction extends DTO
{
    public stdClass $blik_authorize;

    public PaymentIntentNextActionCashappHandleRedirectOrDisplayQrCode $cashapp_handle_redirect_or_display_qr_code;

    public SetupIntentNextActionPixDisplayQrCode $pix_display_qr_code;

    public SetupIntentNextActionRedirectToUrl $redirect_to_url;

    #[Required, Length(max: 5000)]
    public string $type;

    public PaymentIntentNextActionUpiHandleRedirectOrDisplayQrCode $upi_handle_redirect_or_display_qr_code;

    public ValueMap $use_stripe_sdk;

    public SetupIntentNextActionVerifyWithMicrodeposits $verify_with_microdeposits;
}
