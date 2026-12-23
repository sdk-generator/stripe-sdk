<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostCustomersCustomerBodyInvoiceSettingsCustomFields;

final class PostCustomersCustomerBodyInvoiceSettings extends DTO
{
    public PostCustomersCustomerBodyInvoiceSettingsCustomFields|string $custom_fields;

    #[Length(max: 5000)]
    public string $default_payment_method;

    #[Length(max: 5000)]
    public string $footer;

    public string|PostCustomersCustomerBodyInvoiceSettingsRenderingOptionsOption1 $rendering_options;
}
