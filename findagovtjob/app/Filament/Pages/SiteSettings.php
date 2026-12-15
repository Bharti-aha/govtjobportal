<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Alignment;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

/**
 * @property-read Schema $form
 */
class SiteSettings extends Page
{
    /**
     * @var array<string, mixed>|null
     */
    public ?array $data = [];

    protected static string|UnitEnum|null $navigationGroup = 'System';

    protected static ?string $navigationLabel = 'Site Settings';

    protected static ?string $title = 'Site Settings';

    protected static ?int $navigationSort = 1;

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    public function mount(): void
    {
        $this->form->fill(Setting::site());
    }

    public function defaultForm(Schema $schema): Schema
    {
        return $schema
            ->statePath('data');
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('Settings')
                    ->columnSpanFull()
                    ->tabs([
                        Tab::make('General')->schema([
                            Section::make('Brand')
                                ->columns(2)
                                ->schema([
                                    TextInput::make('name')
                                        ->label('Site name')
                                        ->required()
                                        ->maxLength(120),
                                    TextInput::make('timezone')
                                        ->label('Timezone')
                                        ->required()
                                        ->maxLength(64)
                                        ->helperText('Used for the top-bar date (e.g. Asia/Kolkata)'),
                                    TextInput::make('tagline')
                                        ->label('Top-bar tagline')
                                        ->required()
                                        ->maxLength(255)
                                        ->columnSpanFull(),
                                    Textarea::make('meta_description')
                                        ->label('Default meta description')
                                        ->rows(3)
                                        ->maxLength(320)
                                        ->columnSpanFull(),
                                ]),
                        ]),
                        Tab::make('Footer')->schema([
                            Section::make('About & copyright')
                                ->schema([
                                    Textarea::make('footer_about')
                                        ->label('Footer about text')
                                        ->rows(4)
                                        ->required()
                                        ->columnSpanFull(),
                                    TextInput::make('copyright_text')
                                        ->label('Copyright line')
                                        ->required()
                                        ->maxLength(255)
                                        ->helperText('Use {year} for the current year'),
                                    TextInput::make('disclaimer_line')
                                        ->label('Disclaimer line')
                                        ->required()
                                        ->maxLength(255),
                                    Toggle::make('show_admin_login')
                                        ->label('Show Admin Login link in footer')
                                        ->default(true),
                                ]),
                            Section::make('Policy links')
                                ->description('Optional overrides. Prefer Content → Pages (slugs: about, privacy, disclaimer, editorial-policy). Published pages win over these URLs.')
                                ->columns(2)
                                ->schema([
                                    TextInput::make('about_url')->label('About URL')->url()->nullable()->maxLength(255),
                                    TextInput::make('privacy_url')->label('Privacy URL')->url()->nullable()->maxLength(255),
                                    TextInput::make('disclaimer_url')->label('Disclaimer URL')->url()->nullable()->maxLength(255),
                                    TextInput::make('editorial_url')->label('Editorial Policy URL')->url()->nullable()->maxLength(255),
                                ]),
                        ]),
                        Tab::make('Contact & Social')->schema([
                            Section::make('Contact')
                                ->columns(2)
                                ->schema([
                                    TextInput::make('contact_email')
                                        ->label('Contact email')
                                        ->email()
                                        ->nullable()
                                        ->maxLength(255),
                                    TextInput::make('whatsapp')
                                        ->label('WhatsApp number / link')
                                        ->maxLength(255)
                                        ->helperText('Phone number or full https://wa.me/… link'),
                                    TextInput::make('phone')
                                        ->label('Phone number')
                                        ->tel()
                                        ->nullable()
                                        ->maxLength(50),
                                    TextInput::make('support_hours')
                                        ->label('Support hours')
                                        ->nullable()
                                        ->maxLength(120)
                                        ->helperText('Shown under the phone number on the Contact Us page'),
                                    Textarea::make('office_address')
                                        ->label('Office address')
                                        ->rows(2)
                                        ->nullable()
                                        ->maxLength(255)
                                        ->helperText('Shown with a Google map on the Contact Us page. Leave empty to hide the map.')
                                        ->columnSpanFull(),
                                ]),
                            Section::make('Social links')
                                ->columns(2)
                                ->schema([
                                    TextInput::make('facebook_url')->label('Facebook')->url()->nullable()->maxLength(255),
                                    TextInput::make('telegram_url')->label('Telegram')->url()->nullable()->maxLength(255),
                                    TextInput::make('twitter_url')->label('X / Twitter')->url()->nullable()->maxLength(255),
                                    TextInput::make('youtube_url')->label('YouTube')->url()->nullable()->maxLength(255),
                                ]),
                        ]),
                    ]),
            ]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema
            ->components([
                $this->getFormContentComponent(),
            ]);
    }

    public function getFormContentComponent(): Component
    {
        return Form::make([EmbeddedSchema::make('form')])
            ->id('form')
            ->livewireSubmitHandler('save')
            ->footer([
                Actions::make([
                    Action::make('save')
                        ->label('Save settings')
                        ->submit('save')
                        ->keyBindings(['mod+s']),
                ])
                    ->alignment(Alignment::Start)
                    ->key('form-actions'),
            ]);
    }

    public function save(): void
    {
        $data = $this->form->getState();

        Setting::put('site', array_merge(Setting::siteDefaults(), $data));

        Notification::make()
            ->title('Site settings saved')
            ->success()
            ->send();
    }
}
