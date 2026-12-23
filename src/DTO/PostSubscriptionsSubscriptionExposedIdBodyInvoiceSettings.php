<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{PostSubscriptionsSubscriptionExposedIdBodyInvoiceSettingsCustomFields, StringMap};

final class PostSubscriptionsSubscriptionExposedIdBodyInvoiceSettings extends DTO
{
    public StringMap|string $account_tax_ids;

    public PostSubscriptionsSubscriptionExposedIdBodyInvoiceSettingsCustomFields|string $custom_fields;

    public string $description;

    public string $footer;

    public PostSubscriptionsSubscriptionExposedIdBodyInvoiceSettingsIssuer $issuer;
}
