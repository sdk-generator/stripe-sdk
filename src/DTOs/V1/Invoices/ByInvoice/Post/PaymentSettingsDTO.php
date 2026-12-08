<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\ByInvoice\Post;

/**
 * payment_settings
 *
 * Configuration settings for the PaymentIntent that is generated when the invoice is finalized.
 */
final class PaymentSettingsDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\Invoices\ByInvoice\Post\PaymentSettings\DefaultMandateDTO $default_mandate;
    public \StripeSDK\DTOs\V1\Invoices\ByInvoice\Post\PaymentSettings\MethodOptionsDTO $payment_method_options;
    public \StripeSDK\DTOs\V1\Invoices\ByInvoice\Post\PaymentSettings\MethodTypesDTO $payment_method_types;
}
