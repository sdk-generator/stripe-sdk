<?php

declare(strict_types=1);

namespace StripeSDK\V1;

final class Invoices extends \StripeSDK\StripeAPISDK
{
    /** GET /v1/invoices [operationId: GetInvoices] */
    /**
     * List all invoices
     *
     * <p>You can list all invoices, or list the invoices for a specific customer. The invoices are returned sorted by creation date, with the most recently created invoices appearing first.</p>
     */
    public static function get(\StripeSDK\Bodies\Form\V1\Invoices\Get|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\StripeSDK\Params\Query\V1\Invoices\Get $query = null): \StripeSDK\Responses\V1\Invoices\GetStatus200|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Invoices::class)->get($body, $query);
    }

    /** POST /v1/invoices [operationId: PostInvoices] */
    /**
     * Create an invoice
     *
     * <p>This endpoint creates a draft invoice for a given customer. The invoice remains a draft until you <a href="/api/invoices/finalize">finalize</a> the invoice, which allows you to <a href="/api/invoices/pay">pay</a> or <a href="/api/invoices/send">send</a> the invoice to your customers.</p>
     */
    public static function post(\StripeSDK\Bodies\Form\V1\Invoices\Post|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value): \StripeSDK\DTOs\Invoice|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Invoices::class)->post($body);
    }

    /** DELETE /v1/invoices/{invoice} [operationId: DeleteInvoicesInvoice] */
    /**
     * Delete a draft invoice
     *
     * <p>Permanently deletes a one-off invoice draft. This cannot be undone. Attempts to delete invoices that are no longer in a draft state will fail; once an invoice has been finalized or if an invoice is for a subscription, it must be <a href="/api/invoices/void">voided</a>.</p>
     */
    public static function deleteByInvoice(string $invoice, \StripeSDK\Bodies\Form\V1\Invoices\ByInvoice\Delete|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value): \StripeSDK\DTOs\Deleted\Invoice|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Invoices::class)->deleteByInvoice($invoice, $body);
    }

    /** GET /v1/invoices/{invoice} [operationId: GetInvoicesInvoice] */
    /**
     * Retrieve an invoice
     *
     * <p>Retrieves the invoice with the given ID.</p>
     */
    public static function getByInvoice(string $invoice, \StripeSDK\Bodies\Form\V1\Invoices\ByInvoice\Get|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\StripeSDK\Params\Query\V1\Invoices\ByInvoice\Get $query = null): \StripeSDK\DTOs\Invoice|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Invoices::class)->getByInvoice($invoice, $body, $query);
    }

    /** POST /v1/invoices/{invoice} [operationId: PostInvoicesInvoice] */
    /**
     * Update an invoice
     *
     * <p>Draft invoices are fully editable. Once an invoice is <a href="/docs/billing/invoices/workflow#finalized">finalized</a>,
     * you can no longer change most of its details, including monetary values and <code>collection_method</code>. For most invoices,
     * this also includes <code>description</code>.</p>
     *
     * <p>If you would like to stop the Stripe Billing engine from automatically finalizing, reattempting payments on,
     * sending reminders for, or <a href="/docs/billing/invoices/reconciliation">automatically reconciling</a> invoices, pass
     * <code>auto_advance=false</code>.</p>
     */
    public static function postByInvoice(string $invoice, \StripeSDK\Bodies\Form\V1\Invoices\ByInvoice\Post|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value): \StripeSDK\DTOs\Invoice|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Invoices::class)->postByInvoice($invoice, $body);
    }
}
