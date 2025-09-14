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
                Section::make('Banner')
                    ->schema([
                        FileUpload::make('banner_image')
                            ->label('Banner Image')
                            ->image()
                            ->directory('banners')
                            ->required(),

                        TextInput::make('banner_title')
                            ->label('Banner Title')
                            ->default('About CIGP')
                            ->required(),
                    ]),

                // About Content
                TextInput::make('about_heading')
                    ->label('Heading')
                    ->required(),

                RichEditor::make('about_content')
                    ->label('Content')
                    ->toolbarButtons([
                        'bold',
                        'italic',
                        'underline',
                        'bulletList',
                        'orderedList',
                        'link',
                        'blockquote',
                        'h1',
                        'h2',
                        'h3',
                        'h4',
                        'p'
                    ])
                    ->required()
                    ->columnSpanFull(),

                // Services
                Section::make('Services')
                    ->schema([
                        Repeater::make('services')
                            ->label('Service Blocks')
                            ->schema([
                                FileUpload::make('image')
                                    ->label('Service Image')
                                    ->image()
                                    ->directory('services')
                                    ->required(),

                                FileUpload::make('icon')
                                    ->label('Service Icon')
                                    ->disk('public')
                                    ->directory('service_icons')
                                    ->acceptedFileTypes(['image/svg+xml', 'image/png', 'image/jpeg', 'image/webp'])
                                    ->image()
                                    ->maxSize(1024)
                                    ->required(),

                                TextInput::make('title')
                                    ->label('Service Title')
                                    ->required(),
                                TextInput::make('link')
                                    ->label('Link'),

                                Textarea::make('description')
                                    ->label('Description')
                                    ->rows(4),

                            ])
                            ->columns(3),

                        Section::make('About Section')
                            ->schema([
                                TextInput::make('about_title')
                                    ->label('Title')
                                    ->default('We’re Non-Profit Charity & NGO Organization')
                                    ->required(),

                                Textarea::make('about_description')
                                    ->label('Description')
                                    ->rows(5)
                                    ->required(),

                                FileUpload::make('about_image')
                                    ->label('About Image')
                                    ->image()
                                    ->directory('about/images')
                                    ->maxSize(2048),

                                TextInput::make('about_link')
                                    ->label('Learn More Link')
                                    ->url()
                                    ->default('#')
                                    ->nullable(),
                            ])


                    ]),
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
