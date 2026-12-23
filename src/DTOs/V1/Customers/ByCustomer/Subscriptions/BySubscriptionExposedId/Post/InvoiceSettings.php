<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    PostCustomersCustomerSubscriptionsSubscriptionExposedIdBodyInvoiceSettingsCustomFields, StringMap
};
use \StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\InvoiceSettings\Issuer;

final class InvoiceSettings extends DTO
{
    public StringMap|string $account_tax_ids;

    public PostCustomersCustomerSubscriptionsSubscriptionExposedIdBodyInvoiceSettingsCustomFields|string $custom_fields;

    public string $description;

    public string $footer;

    public Issuer $issuer;
}
