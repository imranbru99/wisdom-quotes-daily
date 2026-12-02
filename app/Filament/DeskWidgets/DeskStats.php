<?php

namespace App\Filament\DeskWidgets;

use App\Models\QuoteCard;
use App\Models\CircleMember;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Quotes', (string) QuoteCard::query()->count())
                ->description('Wisdomline')
                ->color('primary'),
            Stat::make('Circle', (string) CircleMember::query()->count())
                ->description('Buddhism')
                ->color('success'),
        ];
    }
}
