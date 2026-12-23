<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\CustomerSessionResourceComponentsResourcePaymentElementResourceFeaturesPaymentMethodAllowRedisplayFilters;
use \StripeSDK\Enums\{SetupFutureUsage4, Status3};

final class CustomerSessionResourceComponentsResourcePaymentElementResourceFeatures extends DTO
{
    #[Required]
    public CustomerSessionResourceComponentsResourcePaymentElementResourceFeaturesPaymentMethodAllowRedisplayFilters $payment_method_allow_redisplay_filters;

    #[Required]
    public Status3 $payment_method_redisplay;

    public ?int $payment_method_redisplay_limit;

    #[Required]
    public Status3 $payment_method_remove;

    #[Required]
    public Status3 $payment_method_save;

    public ?SetupFutureUsage4 $payment_method_save_usage;
}
