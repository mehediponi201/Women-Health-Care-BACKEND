<?php

namespace App\Filament\Resources\MonthlyTasks;

use App\Filament\Resources\MonthlyTasks\Pages\CreateMonthlyTask;
use App\Filament\Resources\MonthlyTasks\Pages\EditMonthlyTask;
use App\Filament\Resources\MonthlyTasks\Pages\ListMonthlyTasks;
use App\Filament\Resources\MonthlyTasks\Schemas\MonthlyTaskForm;
use App\Filament\Resources\MonthlyTasks\Tables\MonthlyTasksTable;
use App\Models\MonthlyTask;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class MonthlyTaskResource extends Resource
{
    protected static ?string $model = MonthlyTask::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'MonthlyTask';

    public static function form(Schema $schema): Schema
    {
        return MonthlyTaskForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MonthlyTasksTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMonthlyTasks::route('/'),
            'create' => CreateMonthlyTask::route('/create'),
            'edit' => EditMonthlyTask::route('/{record}/edit'),
        ];
    }
}
