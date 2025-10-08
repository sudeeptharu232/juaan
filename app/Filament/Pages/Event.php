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
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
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
                // Banner Section
                Section::make('Banner')
                    ->schema([
                        TextInput::make('banner_title')
                            ->label('Banner Title')
                            ->default('Workshops & Events')
                            ->required(),
                        TextInput::make('heading')
                            ->label('Heading')
                            ->default('Workshops & Events'),
                        // ->required(),

                        FileUpload::make('banner_image')
                            ->label('Banner Image')
                            ->image()
                            ->directory('events/banner')
                            ->maxSize(2048),
                    ]),

                // Events List
                Section::make('Events')
                    ->schema([
                        Repeater::make('events')
                            ->label('Event Items')
                            ->schema([
                                FileUpload::make('image')
                                    ->image()
                                    ->directory('events/images')
                                    ->maxSize(2048),

                                TextInput::make('title')
                                    ->label('Event Title')
                                    ->required(),
                                TextInput::make('location')
                                    ->label('Location'),
                                TextInput::make('slug')
                                    ->required()
                                    ->unique()
                                    ->rules(['regex:/^[^\s]*$/'])
                                    ->validationMessages([
                                        'regex' => 'The slug cannot contain spaces.',
                                    ]),
                                Select::make('status')
                                    ->label('Status')
                                    ->options([
                                        'upcoming' => 'Upcoming',
                                        'ongoing'  => 'Ongoing',
                                        'completed' => 'Completed',
                                    ])
                                    ->default('upcoming'),


                                RichEditor::make('description')
                                    ->label('Description')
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
                                    ])->default('')
                                    ->columnSpanFull(),

                                // Add Date and Time
                                DatePicker::make('date')
                                    ->label('Event Date')
                                    ->required()
                                    ->native(false), // for nice UI calendar

                                TimePicker::make('time')
                                    ->label('Event Time')
                                    ->required()
                                    ->withoutSeconds()
                            ])
                            ->columns(1)
                            ->minItems(1),
                    ]),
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
