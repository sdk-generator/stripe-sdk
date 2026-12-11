<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Object;

/**
 * String representing the object's type. Objects of the same type share the same value. Always has the value `list`.
 *
 * Used by:
 * - account.External_accounts.Object
 * - application_fee.Refunds.Object
 * - charge.Refunds.Object
 * - checkout.session.Line_items.Object
 * - credit_note.Lines.Object
 * - customer.Sources.Object
 * - customer.Subscriptions.Object
 * - customer.Tax_ids.Object
 * - file.Links.Object
 * - financial_connections.account_ownership.Owners.Object
 * - financial_connections.session.Accounts.Object
 * - invoice.Lines.Object
 * - and 139 more
 */
enum ExternalAccountsEnum: string
{
    case List_ = 'list';
}
