<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\CustomerSessionResourceComponentsResourcePaymentElementResourceFeaturesPaymentMethodAllowRedisplayFilters;
use \StripeSDK\Enums\{PaymentMethodRedisplay, PaymentMethodRemove, PaymentMethodSave, PaymentMethodSaveUsage};

final class CustomerSessionResourceComponentsResourcePaymentElementResourceFeatures extends DTO
{
    #[Required]
    public CustomerSessionResourceComponentsResourcePaymentElementResourceFeaturesPaymentMethodAllowRedisplayFilters $payment_method_allow_redisplay_filters;

    #[Required]
    public PaymentMethodRedisplay $payment_method_redisplay;

    public ?int $payment_method_redisplay_limit;

    #[Required]
    public PaymentMethodRemove $payment_method_remove;

    #[Required]
    public PaymentMethodSave $payment_method_save;

    public ?PaymentMethodSaveUsage $payment_method_save_usage;
}
