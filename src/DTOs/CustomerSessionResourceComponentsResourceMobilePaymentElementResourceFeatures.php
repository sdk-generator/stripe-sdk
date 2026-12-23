<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\CustomerSessionResourceComponentsResourceMobilePaymentElementResourceFeaturesPaymentMethodAllowRedisplayFilters;
use \StripeSDK\Enums\{
    PaymentMethodRedisplay, PaymentMethodRemove, PaymentMethodSave, PaymentMethodSaveAllowRedisplayOverride
};

final class CustomerSessionResourceComponentsResourceMobilePaymentElementResourceFeatures extends DTO
{
    public ?CustomerSessionResourceComponentsResourceMobilePaymentElementResourceFeaturesPaymentMethodAllowRedisplayFilters $payment_method_allow_redisplay_filters;

    public ?PaymentMethodRedisplay $payment_method_redisplay;

    public ?PaymentMethodRemove $payment_method_remove;

    public ?PaymentMethodSave $payment_method_save;

    public ?PaymentMethodSaveAllowRedisplayOverride $payment_method_save_allow_redisplay_override;
}
