<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{CaptureMethod, Network5, RequestExtendedAuthorization, RequestThreeDSecure, SetupFutureUsage};

final class PaymentIntentPaymentMethodOptionsCard extends DTO
{
    public CaptureMethod $capture_method;

    public ?PaymentMethodOptionsCardInstallments $installments;

    public ?PaymentMethodOptionsCardMandateOptions $mandate_options;

    public ?Network5 $network;

    public RequestExtendedAuthorization $request_extended_authorization;

    public RequestExtendedAuthorization $request_incremental_authorization;

    public RequestExtendedAuthorization $request_multicapture;

    public RequestExtendedAuthorization $request_overcapture;

    public ?RequestThreeDSecure $request_three_d_secure;

    public bool $require_cvc_recollection;

    public SetupFutureUsage $setup_future_usage;

    #[Length(max: 5000)]
    public string $statement_descriptor_suffix_kana;

    #[Length(max: 5000)]
    public string $statement_descriptor_suffix_kanji;
}
