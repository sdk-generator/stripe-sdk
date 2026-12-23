<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentLinksBodySubscriptionDataInvoiceSettings extends DTO
{
    public PostPaymentLinksBodySubscriptionDataInvoiceSettingsIssuer $issuer;
}
