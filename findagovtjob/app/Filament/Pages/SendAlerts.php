<?php

namespace App\Filament\Pages;

use App\Jobs\SendJobAlertJob;
use App\Models\Subscriber;
use App\Services\TelegramNotifier;
use App\Services\WhatsAppNotifier;
use Filament\Actions\Action;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Alignment;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

/**
 * @property-read Schema $form
 */
class SendAlerts extends Page
{
    /**
     * @var array<string, mixed>|null
     */
    public ?array $data = [];

    protected static string|UnitEnum|null $navigationGroup = 'Engagement';

    protected static ?string $navigationLabel = 'Send Alerts';

    protected static ?string $title = 'Send Alerts';

    protected static ?int $navigationSort = 1;

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedBellAlert;

    public function mount(): void
    {
        $telegram = app(TelegramNotifier::class);
        $whatsapp = app(WhatsAppNotifier::class);

        $channels = ['email'];
        if ($telegram->configured()) {
            $channels[] = 'telegram';
        }
        if ($whatsapp->configured()) {
            $channels[] = 'whatsapp';
        }

        $this->form->fill([
            'topic' => 'all',
            'channels' => $channels,
            'intro' => 'New Sarkari update from FindAGovtJob:',
            'cta_label' => 'View on FindAGovtJob',
            'cta_url' => url('/jobs'),
        ]);
    }

    public function defaultForm(Schema $schema): Schema
    {
        return $schema->statePath('data');
    }

    public function form(Schema $schema): Schema
    {
        $activeCount = Subscriber::query()->where('is_active', true)->count();
        $telegramReady = app(TelegramNotifier::class)->configured();
        $whatsappReady = app(WhatsAppNotifier::class)->configured();
        $whatsappRecipients = count(app(WhatsAppNotifier::class)->recipients());

        $channelHelp = collect([
            "Email → {$activeCount} active subscriber(s) via MAIL_*",
            $telegramReady
                ? 'Telegram → channel/chat from TELEGRAM_* env'
                : 'Telegram → set TELEGRAM_BOT_TOKEN + TELEGRAM_CHAT_ID in .env',
            $whatsappReady
                ? "WhatsApp → {$whatsappRecipients} number(s) from WHATSAPP_* env"
                : 'WhatsApp → set WHATSAPP_TOKEN, WHATSAPP_PHONE_NUMBER_ID, WHATSAPP_ALERT_TO in .env',
        ])->implode(' · ');

        return $schema
            ->components([
                Section::make('Compose alert')
                    ->description($channelHelp)
                    ->schema([
                        CheckboxList::make('channels')
                            ->label('Send via')
                            ->options([
                                'email' => 'Email subscribers',
                                'telegram' => 'Telegram channel'.($telegramReady ? '' : ' (not configured)'),
                                'whatsapp' => 'WhatsApp'.($whatsappReady ? '' : ' (not configured)'),
                            ])
                            ->columns(3)
                            ->required()
                            ->helperText('Choose at least one channel. Unconfigured channels are skipped safely.'),
                        Select::make('topic')
                            ->label('Email audience')
                            ->options([
                                'all' => 'All active subscribers',
                                'jobs' => 'Jobs topic',
                                'results' => 'Results topic',
                                'admit_card' => 'Admit Cards topic',
                            ])
                            ->required()
                            ->native(false)
                            ->helperText('Applies to email only. Telegram/WhatsApp broadcast the same message.'),
                        TextInput::make('subject')
                            ->label('Subject / title')
                            ->required()
                            ->maxLength(180)
                            ->placeholder('SSC CGL 2026 – Apply now'),
                        TextInput::make('intro')
                            ->label('Intro line')
                            ->required()
                            ->maxLength(255),
                        Textarea::make('body')
                            ->label('Message')
                            ->required()
                            ->rows(6)
                            ->helperText('Plain text is fine. Keep it short for mobile readers.'),
                        TextInput::make('cta_url')
                            ->label('Button / link URL')
                            ->url()
                            ->nullable()
                            ->maxLength(500),
                        TextInput::make('cta_label')
                            ->label('Button / link label')
                            ->maxLength(60),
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
            ->livewireSubmitHandler('send')
            ->footer([
                Actions::make([
                    Action::make('send')
                        ->label('Send alert now')
                        ->color('primary')
                        ->submit('send')
                        ->keyBindings(['mod+s']),
                ])
                    ->alignment(Alignment::Start)
                    ->key('form-actions'),
            ]);
    }

    public function send(): void
    {
        $data = $this->form->getState();
        $topic = $data['topic'] ?? 'all';
        /** @var list<string> $channels */
        $channels = array_values(array_unique($data['channels'] ?? []));

        if ($channels === []) {
            Notification::make()
                ->title('Pick a channel')
                ->warning()
                ->body('Select at least one of Email, Telegram, or WhatsApp.')
                ->send();

            return;
        }

        $emailCount = 0;
        if (in_array('email', $channels, true)) {
            $emailCount = Subscriber::query()
                ->where('is_active', true)
                ->when($topic !== 'all', function ($query) use ($topic) {
                    $query->where(function ($inner) use ($topic) {
                        $inner->where('topic', 'global')
                            ->orWhere('topic', 'like', '%'.$topic.'%');
                    });
                })
                ->count();
        }

        $wantsTelegram = in_array('telegram', $channels, true);
        $wantsWhatsapp = in_array('whatsapp', $channels, true);
        $telegramReady = app(TelegramNotifier::class)->configured();
        $whatsappReady = app(WhatsAppNotifier::class)->configured();

        $canSend = ($emailCount > 0)
            || ($wantsTelegram && $telegramReady)
            || ($wantsWhatsapp && $whatsappReady);

        if (! $canSend) {
            Notification::make()
                ->title('Nothing to send')
                ->warning()
                ->body('No matching email subscribers, and Telegram/WhatsApp are not configured (or not selected).')
                ->send();

            return;
        }

        /** @var array{email:int,telegram:bool,whatsapp:int} $result */
        $result = SendJobAlertJob::dispatchSync([
            'subject' => $data['subject'],
            'intro' => $data['intro'],
            'body' => $data['body'],
            'cta_url' => $data['cta_url'] ?? null,
            'cta_label' => $data['cta_label'] ?? null,
            'topic' => $topic,
            'channels' => $channels,
        ]);

        $parts = [];
        if (in_array('email', $channels, true)) {
            $parts[] = "email {$result['email']}";
        }
        if ($wantsTelegram) {
            $parts[] = $result['telegram'] ? 'Telegram OK' : 'Telegram failed/skipped';
        }
        if ($wantsWhatsapp) {
            $parts[] = "WhatsApp {$result['whatsapp']}";
        }

        Notification::make()
            ->title('Alert sent')
            ->success()
            ->body(implode(' · ', $parts))
            ->send();
    }
}
