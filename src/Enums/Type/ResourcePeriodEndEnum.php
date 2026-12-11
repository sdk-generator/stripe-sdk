<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * Select how to calculate the end of the invoice item period.
 *
 * Used by:
 * - subscription_schedules_resource_invoice_item_period_resource_period_end.Type
 * - V1.Invoices.CreatePreview.Post.Schedule_details.PhasesItem.Add_invoice_itemsItem.Period.End.Type
 * - V1.SubscriptionSchedules.Post.PhasesItem.Add_invoice_itemsItem.Period.End.Type
 * - V1.SubscriptionSchedules.BySchedule.Post.PhasesItem.Add_invoice_itemsItem.Period.End.Type
 */
enum ResourcePeriodEndEnum: string
{
    case MinItemPeriodEnd = 'min_item_period_end';
    case PhaseEnd = 'phase_end';
    case Timestamp = 'timestamp';
}
