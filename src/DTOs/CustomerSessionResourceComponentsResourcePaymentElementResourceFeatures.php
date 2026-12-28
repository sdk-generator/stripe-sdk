<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\CustomerSessionResourceComponentsResourcePaymentElementResourceFeatures\PaymentMethodAllowRedisplayFilters;
use \StripeSDK\Enums\{
    CustomerSessionResourceComponentsResourceCustomerSheetResourceFeaturesPaymentMethodRemove,
    CustomerSessionResourceComponentsResourceMobilePaymentElementResourceFeaturesPaymentMethodRedisplay,
    CustomerSessionResourceComponentsResourceMobilePaymentElementResourceFeaturesPaymentMethodSave,
    CustomerSessionResourceComponentsResourcePaymentElementResourceFeaturesPaymentMethodSaveUsage
};

final class CustomerSessionResourceComponentsResourcePaymentElementResourceFeatures extends DTO
{
    #[Required]
    public PaymentMethodAllowRedisplayFilters $payment_method_allow_redisplay_filters;

    #[Required]
    public CustomerSessionResourceComponentsResourceMobilePaymentElementResourceFeaturesPaymentMethodRedisplay $payment_method_redisplay;

    public ?int $payment_method_redisplay_limit;

    #[Required]
    public CustomerSessionResourceComponentsResourceCustomerSheetResourceFeaturesPaymentMethodRemove $payment_method_remove;

    #[Required]
    public CustomerSessionResourceComponentsResourceMobilePaymentElementResourceFeaturesPaymentMethodSave $payment_method_save;

    public ?CustomerSessionResourceComponentsResourcePaymentElementResourceFeaturesPaymentMethodSaveUsage $payment_method_save_usage;
}
