<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostAccountSessionsBodyComponentsPaymentDetailsFeatures extends DTO
{
    public bool $capture_payments;

    public bool $destination_on_behalf_of_charge_management;

    public bool $dispute_management;

    public bool $refund_management;

    public bool $smart_disputes_management;
}
