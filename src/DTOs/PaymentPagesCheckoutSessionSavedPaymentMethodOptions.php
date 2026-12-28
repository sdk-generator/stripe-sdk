<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PaymentPagesCheckoutSessionSavedPaymentMethodOptions\AllowRedisplayFilters;
use \StripeSDK\Enums\{
    CustomerSessionResourceComponentsResourceCustomerSheetResourceFeaturesPaymentMethodRemove,
    CustomerSessionResourceComponentsResourceMobilePaymentElementResourceFeaturesPaymentMethodSave
};

final class PaymentPagesCheckoutSessionSavedPaymentMethodOptions extends DTO
{
    public ?AllowRedisplayFilters $allow_redisplay_filters;

    public ?CustomerSessionResourceComponentsResourceCustomerSheetResourceFeaturesPaymentMethodRemove $payment_method_remove;

    public ?CustomerSessionResourceComponentsResourceMobilePaymentElementResourceFeaturesPaymentMethodSave $payment_method_save;
}
