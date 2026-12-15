<?php

namespace App\Filament\Resources\Banners\Schemas;

use App\Models\Banner;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class BannerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')->required()->maxLength(255)->columnSpanFull(),
            TextInput::make('subtitle')->maxLength(255)->columnSpanFull(),
            Select::make('position')
                ->options(Banner::POSITIONS)
                ->required()
                ->native(false),
            TextInput::make('link_url')->url()->maxLength(500)->columnSpanFull(),
            TextInput::make('button_text')->maxLength(50)->default('Visit Now'),
            TextInput::make('bg_color')->maxLength(20)->placeholder('#145da0'),
            FileUpload::make('image_path')
                ->label('Banner image')
                ->image()
                ->directory('banners')
                ->disk('public')
                ->columnSpanFull(),
            Toggle::make('is_active')->default(true),
            TextInput::make('sort_order')->numeric()->default(0),
        ])->columns(2);
    }
}
