<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\ByCustomer\Post;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostCustomersCustomerBodyInvoiceSettingsCustomFields;
use \StripeSDK\DTOs\V1\Customers\ByCustomer\Post\InvoiceSettings\RenderingOptions\Option1;

final class InvoiceSettings extends DTO
{
    public PostCustomersCustomerBodyInvoiceSettingsCustomFields|string $custom_fields;

    #[Length(max: 5000)]
    public string $default_payment_method;

    #[Length(max: 5000)]
    public string $footer;

    public string|Option1 $rendering_options;
}
