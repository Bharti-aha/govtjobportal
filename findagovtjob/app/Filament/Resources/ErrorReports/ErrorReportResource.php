<?php

namespace App\Filament\Resources\ErrorReports;

use App\Filament\Resources\ErrorReports\Pages\CreateErrorReport;
use App\Filament\Resources\ErrorReports\Pages\EditErrorReport;
use App\Filament\Resources\ErrorReports\Pages\ListErrorReports;
use App\Filament\Resources\ErrorReports\Schemas\ErrorReportForm;
use App\Filament\Resources\ErrorReports\Tables\ErrorReportsTable;
use App\Models\ErrorReport;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ErrorReportResource extends Resource
{
    protected static ?string $model = ErrorReport::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedExclamationTriangle;

    protected static string|\UnitEnum|null $navigationGroup = 'Engagement';

    protected static ?string $navigationLabel = 'Error Reports';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return ErrorReportForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ErrorReportsTable::configure($table);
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
            'index' => ListErrorReports::route('/'),
            'create' => CreateErrorReport::route('/create'),
            'edit' => EditErrorReport::route('/{record}/edit'),
        ];
    }
}

