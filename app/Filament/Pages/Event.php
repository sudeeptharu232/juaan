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
use Filament\Forms\Components\TimePicker;

use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Toggle;



class Event extends Page implements Forms\Contracts\HasForms
{
    use Forms\Concerns\InteractsWithForms;
    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.pages.founder';
    protected static ?string $navigationLabel = 'Events';

    public ?array $data = [];

    public function mount(): void
    {
        $saved = Setting::where('key', 'events')->first();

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
                        Textarea::make('hero_subtitle')->label('Subtitle'),
                    ])
                    ->columns(1),

                Section::make('Events ')
                    ->schema([
                        Repeater::make('event_list')
                            ->schema([
                                TextInput::make('title')->required(),
                               DatePicker::make('date')
                                    ->label('Event Date')
                                    ->required(),

                                // From Time
                                TimePicker::make('start_time')
                                    ->label('Start Time')
                                    ->seconds(false),

                                // To Time
                                TimePicker::make('end_time')
                                    ->label('End Time')
                                    ->seconds(false),
                                TextInput::make('venue')->required(),
                                TextInput::make('attendees')->label('Attendees')->numeric(),
                                Textarea::make('description'),
                                FileUpload::make('image')
                            ->label('Icon')
                            ->image()
                            ->directory('events')
                            // ->required()
                            ->maxSize(2048) // 2MB
                            ->enableOpen()
                            ->enableDownload()
                            ->deleteUploadedFileUsing(function ($file) {
                                $filePath = null;

                                if (is_string($file)) {
                                    $filePath = $file;
                                } elseif (is_array($file)) {
                                    $filePath = reset($file);
                                    if (is_array($filePath)) {
                                        $filePath = reset($filePath);
                                    }
                                }

                                if ($filePath && Storage::disk('public')->exists($filePath)) {
                                    Storage::disk('public')->delete($filePath);
                                }
                            })
                            ->columnSpanFull(),
                                TextInput::make('button_label')->default('Register Now'),
                                TextInput::make('button_link')->default('#'),
                            ])
                            ->columns(1)
                    ]),

               

                Section::make('Organize Event Section')
                    ->schema([
                        TextInput::make('organize_heading')->label('Heading')->default('Want to Organize an Event?'),
                        Textarea::make('organize_text')->label('Text'),
                        TextInput::make('organize_link')->label('Contact Link')->default('#'),
                    ])
            ])
            ->statePath('data');
    }



    public function save(): void
    {
        $data = $this->form->getState();

        Setting::updateOrCreate(
            ['key' => 'events'],
            ['value' => json_encode($data)]
        );

        Notification::make()
            ->title('Events section saved successfully!')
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
