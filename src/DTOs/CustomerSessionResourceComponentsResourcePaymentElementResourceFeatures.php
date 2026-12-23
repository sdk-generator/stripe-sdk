<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\CustomerSessionResourceComponentsResourcePaymentElementResourceFeaturesPaymentMethodAllowRedisplayFilters;
use \StripeSDK\Enums\{
    CustomerSessionResourceComponentsResourcePaymentElementResourceFeaturesPaymentMethodRedisplay,
    CustomerSessionResourceComponentsResourcePaymentElementResourceFeaturesPaymentMethodRemove,
    CustomerSessionResourceComponentsResourcePaymentElementResourceFeaturesPaymentMethodSave,
    CustomerSessionResourceComponentsResourcePaymentElementResourceFeaturesPaymentMethodSaveUsage
};

final class CustomerSessionResourceComponentsResourcePaymentElementResourceFeatures extends DTO
{
    #[Required]
    public CustomerSessionResourceComponentsResourcePaymentElementResourceFeaturesPaymentMethodAllowRedisplayFilters $payment_method_allow_redisplay_filters;

    #[Required]
    public CustomerSessionResourceComponentsResourcePaymentElementResourceFeaturesPaymentMethodRedisplay $payment_method_redisplay;

    public ?int $payment_method_redisplay_limit;

    #[Required]
    public CustomerSessionResourceComponentsResourcePaymentElementResourceFeaturesPaymentMethodRemove $payment_method_remove;

    #[Required]
    public CustomerSessionResourceComponentsResourcePaymentElementResourceFeaturesPaymentMethodSave $payment_method_save;

    public ?CustomerSessionResourceComponentsResourcePaymentElementResourceFeaturesPaymentMethodSaveUsage $payment_method_save_usage;
}
