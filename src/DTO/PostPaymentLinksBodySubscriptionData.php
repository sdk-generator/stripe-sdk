<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostPaymentLinksBodySubscriptionData extends DTO
{
    #[Length(max: 500)]
    public string $description;

    public PostPaymentLinksBodySubscriptionDataInvoiceSettings $invoice_settings;

    public StringMap $metadata;

    public int $trial_period_days;

    public PostPaymentLinksBodySubscriptionDataTrialSettings $trial_settings;
}
