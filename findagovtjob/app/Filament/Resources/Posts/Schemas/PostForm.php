<?php

namespace App\Filament\Resources\Posts\Schemas;

use App\Models\Post;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('Post')
                    ->columnSpanFull()
                    ->tabs([
                        Tab::make('Basics')->schema([
                            Select::make('type')
                                ->options(Post::TYPES)
                                ->required()
                                ->native(false),
                            TextInput::make('title')->required()->maxLength(255)->columnSpanFull(),
                            TextInput::make('slug')->maxLength(255)->helperText('Leave blank to auto-generate'),
                            Textarea::make('lead')->rows(3)->columnSpanFull(),
                            TextInput::make('authority')->maxLength(255),
                            Select::make('exam_id')
                                ->relationship('exam', 'title')
                                ->searchable()
                                ->preload()
                                ->nullable(),
                            Select::make('department_id')
                                ->relationship('department', 'name')
                                ->searchable()
                                ->preload()
                                ->nullable(),
                            Select::make('qualification_id')
                                ->relationship('qualification', 'name')
                                ->searchable()
                                ->preload()
                                ->nullable(),
                            Select::make('state_id')
                                ->relationship('state', 'name')
                                ->searchable()
                                ->preload()
                                ->nullable(),
                            TextInput::make('vacancies')->numeric()->minValue(0),
                            DatePicker::make('last_date'),
                            DatePicker::make('declared_at'),
                            TextInput::make('badge_label')->maxLength(100),
                            DatePicker::make('objection_start'),
                            DatePicker::make('objection_end'),
                            Select::make('status')
                                ->options([
                                    'draft' => 'Draft',
                                    'published' => 'Published',
                                    'archived' => 'Archived',
                                ])
                                ->required()
                                ->native(false),
                            DateTimePicker::make('published_at'),
                        ])->columns(2),

                        Tab::make('Facts & Dates')->schema([
                            Repeater::make('facts')
                                ->schema([
                                    TextInput::make('label')->required(),
                                    TextInput::make('value')->required(),
                                ])
                                ->columns(2)
                                ->defaultItems(0)
                                ->collapsible()
                                ->helperText('Labels "Age Limit", "Application Fee" and "Salary" (or "Pay Scale") are also shown on the homepage job cards.')
                                ->columnSpanFull(),
                            Repeater::make('important_dates')
                                ->schema([
                                    TextInput::make('event')->required(),
                                    TextInput::make('detail')->required(),
                                    Toggle::make('highlight')->default(false),
                                ])
                                ->columns(3)
                                ->defaultItems(0)
                                ->collapsible()
                                ->columnSpanFull(),
                        ]),

                        Tab::make('Content')->schema([
                            RichEditor::make('body_html')->columnSpanFull(),
                            Repeater::make('steps')
                                ->schema([
                                    TextInput::make('text')->required()->label('Step'),
                                ])
                                ->defaultItems(0)
                                ->collapsible()
                                ->columnSpanFull(),
                            Repeater::make('bullets')
                                ->schema([
                                    TextInput::make('text')->required()->label('Bullet'),
                                ])
                                ->defaultItems(0)
                                ->collapsible()
                                ->columnSpanFull(),
                            Repeater::make('tables')
                                ->schema([
                                    TextInput::make('title')->required(),
                                    Textarea::make('headers_csv')
                                        ->label('Headers (comma-separated)')
                                        ->required(),
                                    Textarea::make('rows_pipe')
                                        ->label('Rows (one per line, cells with |)')
                                        ->rows(5)
                                        ->required(),
                                ])
                                ->defaultItems(0)
                                ->collapsible()
                                ->columnSpanFull(),
                        ]),

                        Tab::make('Links & FAQs')->schema([
                            Repeater::make('official_links')
                                ->schema([
                                    TextInput::make('label')->required(),
                                    TextInput::make('description'),
                                    TextInput::make('url')->required()->url(),
                                    Select::make('style')
                                        ->options([
                                            'primary' => 'Primary',
                                            'outline' => 'Outline',
                                            'light' => 'Light',
                                        ])
                                        ->default('primary'),
                                    Toggle::make('external')->default(true),
                                ])
                                ->columns(2)
                                ->defaultItems(0)
                                ->collapsible()
                                ->columnSpanFull(),
                            Repeater::make('faqs')
                                ->schema([
                                    TextInput::make('question')->required(),
                                    Textarea::make('answer')->required()->rows(3),
                                ])
                                ->defaultItems(0)
                                ->collapsible()
                                ->columnSpanFull(),
                        ]),

                        Tab::make('Verification & SEO')->schema([
                            Toggle::make('is_verified')->label('Source verified'),
                            DateTimePicker::make('verified_at'),
                            TextInput::make('verified_by'),
                            TextInput::make('source_url')->url()->columnSpanFull(),
                            TextInput::make('meta_title')->maxLength(255)->columnSpanFull(),
                            Textarea::make('meta_description')->rows(3)->columnSpanFull(),
                        ])->columns(2),
                    ]),
            ]);
    }
}
