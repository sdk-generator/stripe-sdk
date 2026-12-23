<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{PostSubscriptionSchedulesBodyDefaultSettingsInvoiceSettingsCustomFields, StringMap};

final class PostSubscriptionSchedulesBodyDefaultSettingsInvoiceSettings extends DTO
{
    public StringMap|string $account_tax_ids;

    public PostSubscriptionSchedulesBodyDefaultSettingsInvoiceSettingsCustomFields|string $custom_fields;

    public int $days_until_due;

    public string $description;

    public string $footer;

    public PostSubscriptionSchedulesBodyDefaultSettingsInvoiceSettingsIssuer $issuer;
}
