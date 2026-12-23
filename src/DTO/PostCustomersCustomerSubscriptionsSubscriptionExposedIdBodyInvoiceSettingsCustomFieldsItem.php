<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class PostCustomersCustomerSubscriptionsSubscriptionExposedIdBodyInvoiceSettingsCustomFieldsItem extends DTO
{
    #[Required, Length(max: 40)]
    public string $name;

    #[Required, Length(max: 140)]
    public string $value;
}
