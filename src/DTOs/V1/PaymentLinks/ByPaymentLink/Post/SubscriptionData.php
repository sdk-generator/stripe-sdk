<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post;

use \stdClass;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\SubscriptionData\InvoiceSettings;
use \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\SubscriptionData\TrialSettings\Option1;

final class SubscriptionData extends DTO
{
    public InvoiceSettings $invoice_settings;

    public string|stdClass $metadata;

    public int|string $trial_period_days;

    public string|Option1 $trial_settings;
}
