<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PaymentLinksResourceSubscriptionData extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $description;

    #[Required]
    public PaymentLinksResourceSubscriptionDataInvoiceSettings $invoice_settings;

    #[Required]
    public StringMap $metadata;

    public ?int $trial_period_days;

    public ?SubscriptionsTrialsResourceTrialSettings $trial_settings;
}
