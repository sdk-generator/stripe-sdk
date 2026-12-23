<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\CustomerSessionResourceComponentsResourceCustomerSheetResourceFeaturesPaymentMethodAllowRedisplayFilters;
use \StripeSDK\Enums\PaymentMethodRemove;

final class CustomerSessionResourceComponentsResourceCustomerSheetResourceFeatures extends DTO
{
    public ?CustomerSessionResourceComponentsResourceCustomerSheetResourceFeaturesPaymentMethodAllowRedisplayFilters $payment_method_allow_redisplay_filters;

    public ?PaymentMethodRemove $payment_method_remove;
}
