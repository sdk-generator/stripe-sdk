<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\Invoices\ByInvoice\UpdateLines;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'expand' => 'nested',
        'invoice_metadata' => 'nested',
        'lines' => 'nested',
    ];

    public const array REQUIRED_FIELDS = [
        'lines',
    ];

    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
    /**
     * Set of [key-value pairs](https://docs.stripe.com/api/metadata) that you can attach to an object. This can be useful for storing additional information about the object in a structured format. Individual keys can be unset by posting an empty value to them. All keys can be unset by posting an empty value to `metadata`. For [type=subscription](https://docs.stripe.com/api/invoices/line_item#invoice_line_item_object-type) line items, the incoming metadata specified on the request is directly used to set this value, in contrast to [type=invoiceitem](api/invoices/line_item#invoice_line_item_object-type) line items, where any existing metadata on the invoice line is merged with the incoming data.
     */
    public \StripeSDK\DTOs\V1\Invoices\ByInvoice\UpdateLines\Post\InvoiceMetadataMap|\SDKGenerator\Runtime\Clear $invoice_metadata;
    /**
     * The line items to update.
     */
    public \StripeSDK\Collections\V1\Invoices\ByInvoice\UpdateLines\Post\UpdateLinesLinesArray $lines;
}
