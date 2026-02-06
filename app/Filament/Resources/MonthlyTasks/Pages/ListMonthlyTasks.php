<?php

namespace App\Filament\Resources\MonthlyTasks\Pages;

use App\Filament\Resources\MonthlyTasks\MonthlyTaskResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMonthlyTasks extends ListRecords
{
    protected static string $resource = MonthlyTaskResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
