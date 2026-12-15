<?php

namespace App\Filament\Resources\Exams\Schemas;

use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ExamForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')->required()->maxLength(255)->columnSpanFull(),
                TextInput::make('slug')->maxLength(255),
                Select::make('department_id')
                    ->relationship('department', 'name')
                    ->searchable()
                    ->preload(),
                TextInput::make('cycle_year')->numeric(),
                Select::make('status')
                    ->options([
                        'upcoming' => 'Upcoming',
                        'ongoing' => 'Ongoing',
                        'closed' => 'Closed',
                    ])
                    ->required()
                    ->native(false),
                Select::make('current_stage')
                    ->options([
                        'notification' => 'Notification',
                        'application' => 'Application',
                        'exam' => 'Exam',
                        'admit_card' => 'Admit Card',
                        'answer_key' => 'Answer Key',
                        'result' => 'Result',
                    ])
                    ->required()
                    ->native(false),
                Repeater::make('lifecycle')
                    ->schema([
                        TextInput::make('label')->required(),
                        TextInput::make('date'),
                        Select::make('state')
                            ->options([
                                'done' => 'Done',
                                'current' => 'Current',
                                'upcoming' => 'Upcoming',
                            ])
                            ->default('upcoming'),
                    ])
                    ->columns(3)
                    ->defaultItems(6)
                    ->columnSpanFull(),
                TextInput::make('seo_title')->maxLength(255)->columnSpanFull(),
                Textarea::make('seo_description')->rows(3)->columnSpanFull(),
            ])->columns(2);
    }
}
