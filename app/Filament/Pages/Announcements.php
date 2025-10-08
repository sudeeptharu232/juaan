<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Section;
use App\Models\Setting;
use Filament\Notifications\Notification;
use Filament\Actions;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\DatePicker;


class Announcements extends Page implements Forms\Contracts\HasForms
{
    use Forms\Concerns\InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationLabel = 'Announcements';
    protected static string $view = 'filament.pages.founder';

    public ?array $data = [];

    public function mount(): void
    {
        $saved = Setting::where('key', 'announcements')->first();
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
                        TextInput::make('hero_title')->label('Hero Title')->required(),
                        TextInput::make('hero_subtitle')->label('Hero Subtitle'),
                    ]),
                Section::make('Announcements')
                    ->schema([
                        Repeater::make('announcements')
                            ->schema([
                                TextInput::make('title')->label('Title')->required(),
                                TextInput::make('subtitle')->label('Subtitle'),
                                FileUpload::make('image')
                                    ->label('Image')
                                    ->image()
                                    ->directory('images/announcements')
                                    ->maxSize(2048),
                                 DatePicker::make('date')
                                    ->required()
                                    ->displayFormat('F d, Y'),
                                Grid::make(2)
                                    ->schema([
                                        TextInput::make('from_time')
                                            ->label('From Time')
                                            ->type('time')
                                            ->nullable(),

                                        TextInput::make('to_time')
                                            ->label('To Time')
                                            ->type('time')
                                            ->nullable(),
                                    ]),
                                     TextInput::make('slug')
                                    ->required()
                                    ->unique()
                                    ->rules(['regex:/^[^\s]*$/'])
                                    ->validationMessages([
                                        'regex' => 'The slug cannot contain spaces.',
                                    ]),
                                TextInput::make('location')->label('Location')->nullable(),
                                Textarea::make('description')->label('Description')->rows(3),
                                TextInput::make('read_more_link')
                                    ->label('Read More Link')
                                    ->default('#'),
                            ])
                            ->orderable()
                            ->addActionLabel('Add Announcement'),
                    ]),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();

        Setting::updateOrCreate(
            ['key' => 'announcements'],
            ['value' => json_encode($data)]
        );

        Notification::make()
            ->title('Announcements saved successfully!')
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
