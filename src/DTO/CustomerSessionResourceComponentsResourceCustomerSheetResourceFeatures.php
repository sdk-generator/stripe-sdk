<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\CustomerSessionResourceComponentsResourceCustomerSheetResourceFeaturesPaymentMethodAllowRedisplayFilters;
use \StripeSDK\Enums\Status3;

final class CustomerSessionResourceComponentsResourceCustomerSheetResourceFeatures extends DTO
{
    public ?CustomerSessionResourceComponentsResourceCustomerSheetResourceFeaturesPaymentMethodAllowRedisplayFilters $payment_method_allow_redisplay_filters;

    public ?Status3 $payment_method_remove;
}
