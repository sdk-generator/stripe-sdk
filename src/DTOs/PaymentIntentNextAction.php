<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \stdClass;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\ValueMap;

final class PaymentIntentNextAction extends DTO
{
    public PaymentIntentNextActionAlipayHandleRedirect $alipay_handle_redirect;

    public stdClass $blik_authorize;

    public PaymentIntentNextActionBoleto $boleto_display_details;

    public PaymentIntentNextActionCardAwaitNotification $card_await_notification;

    public PaymentIntentNextActionCashappHandleRedirectOrDisplayQrCode $cashapp_handle_redirect_or_display_qr_code;

    public PaymentIntentNextActionDisplayBankTransferInstructions $display_bank_transfer_instructions;

    public PaymentIntentNextActionKlarnaDisplayQrCode $klarna_display_qr_code;

    public PaymentIntentNextActionKonbini $konbini_display_details;

    public PaymentIntentNextActionDisplayMultibancoDetails $multibanco_display_details;

    public PaymentIntentNextActionDisplayOxxoDetails $oxxo_display_details;

    public PaymentIntentNextActionPaynowDisplayQrCode $paynow_display_qr_code;

    public PaymentIntentNextActionPixDisplayQrCode $pix_display_qr_code;

    public PaymentIntentNextActionPromptpayDisplayQrCode $promptpay_display_qr_code;

    public PaymentIntentNextActionRedirectToUrl $redirect_to_url;

    public PaymentIntentNextActionSwishHandleRedirectOrDisplayQrCode $swish_handle_redirect_or_display_qr_code;

    #[Required, Length(max: 5000)]
    public string $type;

    public PaymentIntentNextActionUpiHandleRedirectOrDisplayQrCode $upi_handle_redirect_or_display_qr_code;

    public ValueMap $use_stripe_sdk;

    public PaymentIntentNextActionVerifyWithMicrodeposits $verify_with_microdeposits;

    public PaymentIntentNextActionWechatPayDisplayQrCode $wechat_pay_display_qr_code;

    public PaymentIntentNextActionWechatPayRedirectToAndroidApp $wechat_pay_redirect_to_android_app;

    public PaymentIntentNextActionWechatPayRedirectToIosApp $wechat_pay_redirect_to_ios_app;
}
