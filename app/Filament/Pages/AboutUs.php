<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Section;
use App\Models\Setting;
use Filament\Notifications\Notification;
use Filament\Forms\Components\FileUpload;
use Filament\Actions;
use Illuminate\Support\Facades\Storage;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Toggle;



class AboutUs extends Page implements Forms\Contracts\HasForms
{
    use Forms\Concerns\InteractsWithForms;
    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.pages.founder';
    protected static ?string $navigationLabel = 'AboutUs';

    public ?array $data = [];

    public function mount(): void
    {
        $saved = Setting::where('key', 'about')->first();

        if ($saved && $saved->value) {
            $this->form->fill(json_decode($saved->value, true));
        }
    }

   public function form(Form $form): Form
{
    return $form
        ->schema([

            // Hero Section
            Section::make('Hero Section')
                ->schema([
                    TextInput::make('hero_title')
                        ->label('Hero Title')
                        ->default('About Our Chapter')
                        ->required(),

                    Textarea::make('hero_subtitle')
                        ->label('Hero Subtitle')
                        ->default("Building bridges between Nepal and the world through APU's global network"),
                ])
                ->columns(1),

            // Story, Mission & Vision
            Section::make('Story, Mission & Vision')
                ->schema([
                    RichEditor::make('story')
                        ->label('Our Story')
                        ->default('The APU Alumni Association Nepal Chapter was established in 2015 ...')
                        ->columnSpanFull(),

                    Textarea::make('mission')
                        ->label('Our Mission')
                        ->default('To foster lifelong connections among APU alumni in Nepal ...'),

                    Textarea::make('vision')
                        ->label('Our Vision')
                        ->default('To be the premier platform connecting APU-Nepal alumni worldwide ...'),
                ])
                ->columns(1),

            // Leadership Team
            Section::make('Leadership Team')
                ->schema([
                    Repeater::make('leadership')
                        ->label('Leaders')
                        ->schema([
                            TextInput::make('name')->required(),
                            TextInput::make('position')->required(),
                            TextInput::make('class'),
                            TextInput::make('program'),
                            FileUpload::make('image')
                                ->image()
                                ->directory('about/leadership')
                                ->maxSize(2048)
                                ->enableOpen()
                                ->enableDownload(),
                        ])
                        ->columns(2),
                ]),

            // Global Connect
            Section::make('Global Connect')
                ->schema([
                    TextInput::make('global_title')
                        ->label('Section Title')
                        ->default('Connect with APU Global'),

                    Textarea::make('global_description')
                        ->label('Description')
                        ->default('We are proud to be part of the larger APU Alumni Association worldwide ...'),

                    TextInput::make('global_link')
                        ->label('Global Alumni Link')
                        ->url()
                        ->default('https://www.apu.ac.jp/en/'),
                ])
                ->columns(1),
        ])
        ->statePath('data');
}


    public function save(): void
    {
        $data = $this->form->getState();

        Setting::updateOrCreate(
            ['key' => 'about'],
            ['value' => json_encode($data)]
        );

        Notification::make()
            ->title('about section saved successfully!')
            ->success()
            ->send();
    }
    public function getFormActions(): array
    {
        return [
            Actions\Action::make('save')
                ->label('Save')
                ->color('primary')
                ->submit('save')
                ->keyBindings(['mod+s'])
                ->extraAttributes([
                    'wire:loading.attr' => 'disabled',
                ]),
        ];
    }
}
