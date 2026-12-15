<?php

namespace App\Filament\Resources\ErrorReports\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ErrorReportForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('post_id')->relationship('post', 'title')->searchable()->nullable(),
            TextInput::make('url'),
            TextInput::make('issue_type'),
            Textarea::make('message')->required()->rows(4)->columnSpanFull(),
            TextInput::make('reporter_email')->email(),
            Select::make('status')
                ->options([
                    'open' => 'Open',
                    'investigating' => 'Investigating',
                    'fixed' => 'Fixed',
                    'rejected' => 'Rejected',
                ])
                ->required(),
        ])->columns(2);
    }
}
