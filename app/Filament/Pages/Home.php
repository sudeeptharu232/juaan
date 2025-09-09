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
use Filament\Forms\Components\Select;  



class Home extends Page implements Forms\Contracts\HasForms
{
    use Forms\Concerns\InteractsWithForms;
    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.pages.founder';
    protected static ?string $navigationLabel = 'Home';

    public ?array $data = [];

    public function mount(): void
    {
        $saved = Setting::where('key', 'home')->first();

        if ($saved && $saved->value) {
            $this->form->fill(json_decode($saved->value, true));
        }
    }

  public function form(Form $form): Form
{
    return $form
        ->schema([

            Section::make('Hero Section')
                ->schema([
                    TextInput::make('hero_title')
                        ->label('Title')
                        ->required(),

                    Textarea::make('hero_subtitle')
                        ->label('Subtitle'),

                    FileUpload::make('hero_banner')
                        ->label('Banner Image')
                        ->image()
                        ->directory('home/hero')
                        ->maxSize(2048)
                        ->enableOpen()
                        ->enableDownload(),

                   // Fixed Buttons
       

        TextInput::make('join_our_community_link')
            ->label('Join Our Community'),
            // ->default('join.html')
            // ->required(),

       

        TextInput::make('learn_more_link')
            ->label('Learn More'),
            // ->default('about.html')
            // ->required(),
                ])
                ->columns(1),

            Section::make('Quick Links')
                ->schema([
                    Repeater::make('quick_links')
                        ->schema([
                            TextInput::make('title')->required(),
                            Textarea::make('description'),
                            TextInput::make('link')->required(),
                            FileUpload::make('icon')
                                ->label('Upload SVG Icon')
                                ->directory('icons') 
                                ->disk('public')     
                                ->image()            
                                ->acceptedFileTypes(['image/svg+xml']) 
                                ->maxSize(1024), 
                            Select::make('color')
                                ->options([
                                    'red' => 'Red',
                                    'blue' => 'Blue',
                                    'yellow' => 'Yellow',
                                    'green' => 'Green',
                                ]),
                        ])
                        ->columns(2),
                ]),
        ])
        ->statePath('data');
}



    public function save(): void
    {
        $data = $this->form->getState();

        Setting::updateOrCreate(
            ['key' => 'home'],
            ['value' => json_encode($data)]
        );

        Notification::make()
            ->title('Home section saved successfully!')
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
