<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Collections\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\InvoiceSettings\CustomFields;
use \StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\InvoiceSettings\Issuer;

final class InvoiceSettings extends DTO
{
    public StringMap|string $account_tax_ids;

    public CustomFields|string $custom_fields;

    public string $description;

    public string $footer;

    public Issuer $issuer;
}
