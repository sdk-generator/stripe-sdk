<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * Select how to calculate the start of the invoice item period.
 *
 * Used by:
 * - subscription_schedules_resource_invoice_item_period_resource_period_start.Type
 * - V1.Invoices.CreatePreview.Post.Schedule_details.PhasesItem.Add_invoice_itemsItem.Period.Start.Type
 * - V1.SubscriptionSchedules.Post.PhasesItem.Add_invoice_itemsItem.Period.Start.Type
 * - V1.SubscriptionSchedules.BySchedule.Post.PhasesItem.Add_invoice_itemsItem.Period.Start.Type
 */
enum ResourcePeriodStartEnum: string
{
    case MaxItemPeriodStart = 'max_item_period_start';
    case PhaseStart = 'phase_start';
    case Timestamp = 'timestamp';
}
