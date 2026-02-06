<?php

namespace App\Filament\Resources\MonthlyTasks\Pages;

use App\Filament\Resources\MonthlyTasks\MonthlyTaskResource;
use Filament\Resources\Pages\CreateRecord;

class CreateMonthlyTask extends CreateRecord
{
    protected static string $resource = MonthlyTaskResource::class;
}
