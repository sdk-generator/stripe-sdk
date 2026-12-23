<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{PostSubscriptionSchedulesScheduleBodyDefaultSettingsInvoiceSettingsCustomFields, StringMap};

final class PostSubscriptionSchedulesScheduleBodyDefaultSettingsInvoiceSettings extends DTO
{
    public StringMap|string $account_tax_ids;

    public PostSubscriptionSchedulesScheduleBodyDefaultSettingsInvoiceSettingsCustomFields|string $custom_fields;

    public int $days_until_due;

    public string $description;

    public string $footer;

    public PostSubscriptionSchedulesScheduleBodyDefaultSettingsInvoiceSettingsIssuer $issuer;
}
