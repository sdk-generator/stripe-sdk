<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostCheckoutSessionsBodyCustomText extends DTO
{
    public string|PostCheckoutSessionsBodyCustomTextAfterSubmitOption1 $after_submit;

    public string|PostCheckoutSessionsBodyCustomTextShippingAddressOption1 $shipping_address;

    public string|PostCheckoutSessionsBodyCustomTextSubmitOption1 $submit;

    public string|PostCheckoutSessionsBodyCustomTextTermsOfServiceAcceptanceOption1 $terms_of_service_acceptance;
}
