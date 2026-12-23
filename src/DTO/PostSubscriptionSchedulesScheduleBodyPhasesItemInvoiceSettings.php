<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{PostSubscriptionSchedulesScheduleBodyPhasesItemInvoiceSettingsCustomFields, StringMap};

final class PostSubscriptionSchedulesScheduleBodyPhasesItemInvoiceSettings extends DTO
{
    public StringMap|string $account_tax_ids;

    public PostSubscriptionSchedulesScheduleBodyPhasesItemInvoiceSettingsCustomFields|string $custom_fields;

    public int $days_until_due;

    public string $description;

    public string $footer;

    public PostSubscriptionSchedulesScheduleBodyPhasesItemInvoiceSettingsIssuer $issuer;
}
