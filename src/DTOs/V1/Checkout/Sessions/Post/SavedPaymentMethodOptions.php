<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\V1\Checkout\Sessions\Post\SavedPaymentMethodOptions\AllowRedisplayFilters;
use \StripeSDK\Enums\{
    CustomerSessionResourceComponentsResourceCustomerSheetResourceFeaturesPaymentMethodRemove,
    CustomerSessionResourceComponentsResourceMobilePaymentElementResourceFeaturesPaymentMethodSave
};

final class SavedPaymentMethodOptions extends DTO
{
    public AllowRedisplayFilters $allow_redisplay_filters;

    public CustomerSessionResourceComponentsResourceCustomerSheetResourceFeaturesPaymentMethodRemove $payment_method_remove;

    public CustomerSessionResourceComponentsResourceMobilePaymentElementResourceFeaturesPaymentMethodSave $payment_method_save;
}
