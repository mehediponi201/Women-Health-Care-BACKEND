<?php

namespace App\Filament\Resources\MonthlyTasks\Pages;

use App\Filament\Resources\MonthlyTasks\MonthlyTaskResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditMonthlyTask extends EditRecord
{
    protected static string $resource = MonthlyTaskResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
