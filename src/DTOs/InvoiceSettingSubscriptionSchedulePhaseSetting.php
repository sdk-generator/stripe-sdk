<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    InvoiceSettingSubscriptionSchedulePhaseSettingAccountTaxIds,
    InvoiceSettingSubscriptionSchedulePhaseSettingCustomFields
};

final class InvoiceSettingSubscriptionSchedulePhaseSetting extends DTO
{
    public ?InvoiceSettingSubscriptionSchedulePhaseSettingAccountTaxIds $account_tax_ids;

    public ?InvoiceSettingSubscriptionSchedulePhaseSettingCustomFields $custom_fields;

    public ?int $days_until_due;

    #[Length(max: 5000), NullableField]
    public ?string $description;

    #[Length(max: 5000), NullableField]
    public ?string $footer;

    public ?ConnectAccountReference $issuer;
}
