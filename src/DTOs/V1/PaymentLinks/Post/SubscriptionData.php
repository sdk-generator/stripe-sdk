<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentLinks\Post;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\PaymentLinks\Post\SubscriptionData\{InvoiceSettings, TrialSettings};

final class SubscriptionData extends DTO
{
    #[Length(max: 500)]
    public string $description;

    public InvoiceSettings $invoice_settings;

    public StringMap $metadata;

    public int $trial_period_days;

    public TrialSettings $trial_settings;
}
