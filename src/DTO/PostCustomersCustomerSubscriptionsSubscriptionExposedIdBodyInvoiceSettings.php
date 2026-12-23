<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    PostCustomersCustomerSubscriptionsSubscriptionExposedIdBodyInvoiceSettingsCustomFields, StringMap
};

final class PostCustomersCustomerSubscriptionsSubscriptionExposedIdBodyInvoiceSettings extends DTO
{
    public StringMap|string $account_tax_ids;

    public PostCustomersCustomerSubscriptionsSubscriptionExposedIdBodyInvoiceSettingsCustomFields|string $custom_fields;

    public string $description;

    public string $footer;

    public PostCustomersCustomerSubscriptionsSubscriptionExposedIdBodyInvoiceSettingsIssuer $issuer;
}
