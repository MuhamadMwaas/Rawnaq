<?php

namespace App\Filament\Widgets;

use App\Enums\OrderStatus;
use App\Models\ContactMessage;
use App\Models\Order;
use App\Support\Money;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class OrdersStatsWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $today = Order::whereDate('created_at', today())->count();
        $week = Order::whereBetween('created_at', [now()->startOfWeek(), now()])->count();
        $month = Order::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)->count();
        $pending = Order::where('status', OrderStatus::Pending->value)->count();
        $unreadMessages = ContactMessage::unread()->count();

        // Revenue: confirmed/delivered only (spec §10).
        $revenue = (float) Order::query()
            ->whereIn('status', [OrderStatus::Confirmed->value, OrderStatus::Delivered->value])
            ->sum('grand_total');

        return [
            Stat::make(__('widgets.orders_today'), $today)
                ->description(__('widgets.orders_period', ['period' => __('widgets.today')]))
                ->icon('heroicon-o-shopping-bag')
                ->color('info'),
            Stat::make(__('widgets.orders_week'), $week)
                ->color('primary'),
            Stat::make(__('widgets.orders_month'), $month)
                ->color('success'),
            Stat::make(__('widgets.pending_orders'), $pending)
                ->description($pending > 0 ? __('widgets.needs_action') : null)
                ->url($pending > 0 ? '/admin/orders?tableSearch=&tableFilters[status][value]=pending' : null)
                ->color('warning'),
            Stat::make(__('widgets.revenue'), Money::format($revenue))
                ->description(__('widgets.confirmed_only'))
                ->color('sage'),
            Stat::make(__('widgets.unread_messages'), $unreadMessages)
                ->url($unreadMessages > 0 ? '/admin/contact-messages' : null)
                ->color($unreadMessages > 0 ? 'danger' : 'gray'),
        ];
    }
}
