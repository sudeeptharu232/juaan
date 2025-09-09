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

use Illuminate\Support\Facades\Storage;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Toggle;



class Contact extends Page implements Forms\Contracts\HasForms
{
    use Forms\Concerns\InteractsWithForms;
    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.pages.founder';
    protected static ?string $navigationLabel = 'Contact';

    public ?array $data = [];

    public function mount(): void
    {
        $saved = Setting::where('key', 'contact')->first();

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
                        TextInput::make('hero_title')->label('Title')->required(),
                        Textarea::make('hero_subtitle')->label('Subtitle')->required(),
                    ]),
                
                Section::make('Get in Touch')
                ->schema([
                    TextInput::make('address')->label('Office Address')->required(),

                    Repeater::make('phones')
                        ->label('Phone Numbers')
                        ->schema([
                            TextInput::make('number')->label('Phone')->required(),
                        ])
                        ->columns(1)
                        ->default([
                            ['number' => '+977-1-4444444'],
                            ['number' => '+977-9841234567'],
                        ]),

                    Repeater::make('emails')
                        ->label('Email Addresses')
                        ->schema([
                            TextInput::make('email')->label('Email')->email()->required(),
                        ])
                        ->columns(1)
                        ->default([
                            ['email' => 'info@apunepal.org'],
                            ['email' => 'president@apunepal.org'],
                        ]),

                    TextInput::make('response_time')
                        ->label('Response Time')
                        ->default('We typically respond within 24 hours during business days'),
                ]),

                
                Section::make('Office Hours')
                    ->schema([
                        Repeater::make('office_hours')
                            ->schema([
                                TextInput::make('day')->label('Day')->required(),
                                TextInput::make('time')->label('Time')->required(),
                            ])
                    ]),
                
                Section::make('Map Info')
                    ->schema([
                        TextInput::make('map_text')->label('Map Placeholder')->default('Interactive Map Coming Soon - Thamel, Kathmandu'),
                    ])
            ])
            ->statePath('data');
    }



    public function save(): void
    {
        $data = $this->form->getState();

        Setting::updateOrCreate(
            ['key' => 'contact'],
            ['value' => json_encode($data)]
        );

        Notification::make()
            ->title('Contact section saved successfully!')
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
