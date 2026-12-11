<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * The type of the credit note line item, one of `invoice_line_item` or `custom_line_item`. When the type is `invoice_line_item` there is an additional `invoice_line_item` property on the resource the value of which is the id of the credited line item on the invoice.
 *
 * Used by:
 * - credit_note_line_item.Type
 * - V1.CreditNotes.Post.LinesItem.Type
 * - V1.CreditNotes.Preview.Get.Query.LinesItem.Type
 * - V1.CreditNotes.Preview.Lines.Get.Query.LinesItem.Type
 */
enum LineItemEnum: string
{
    case CustomLineItem = 'custom_line_item';
    case InvoiceLineItem = 'invoice_line_item';
}
