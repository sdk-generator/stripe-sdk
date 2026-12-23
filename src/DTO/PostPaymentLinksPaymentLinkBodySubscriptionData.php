<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Models\DTO;

final class PostPaymentLinksPaymentLinkBodySubscriptionData extends DTO
{
    public PostPaymentLinksPaymentLinkBodySubscriptionDataInvoiceSettings $invoice_settings;

    public string|stdClass $metadata;

    public int|string $trial_period_days;

    public string|PostPaymentLinksPaymentLinkBodySubscriptionDataTrialSettingsOption1 $trial_settings;
}
