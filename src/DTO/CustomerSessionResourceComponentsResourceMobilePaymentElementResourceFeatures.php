<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\CustomerSessionResourceComponentsResourceMobilePaymentElementResourceFeaturesPaymentMethodAllowRedisplayFilters;
use \StripeSDK\Enums\{AllowRedisplay, Status3};

final class CustomerSessionResourceComponentsResourceMobilePaymentElementResourceFeatures extends DTO
{
    public ?CustomerSessionResourceComponentsResourceMobilePaymentElementResourceFeaturesPaymentMethodAllowRedisplayFilters $payment_method_allow_redisplay_filters;

    public ?Status3 $payment_method_redisplay;

    public ?Status3 $payment_method_remove;

    public ?Status3 $payment_method_save;

    public ?AllowRedisplay $payment_method_save_allow_redisplay_override;
}
