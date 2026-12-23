<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SubscriptionSchedules\Post\Phases\Item;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{PostSubscriptionSchedulesBodyPhasesItemInvoiceSettingsCustomFields, StringMap};
use \StripeSDK\DTOs\V1\SubscriptionSchedules\Post\Phases\Item\InvoiceSettings\Issuer;

final class InvoiceSettings extends DTO
{
    public StringMap|string $account_tax_ids;

    public PostSubscriptionSchedulesBodyPhasesItemInvoiceSettingsCustomFields|string $custom_fields;

    public int $days_until_due;

    public string $description;

    public string $footer;

    public Issuer $issuer;
}
