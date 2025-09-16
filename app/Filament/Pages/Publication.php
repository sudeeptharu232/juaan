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



class Publication extends Page implements Forms\Contracts\HasForms
{
    use Forms\Concerns\InteractsWithForms;
    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.pages.founder';
    protected static ?string $navigationLabel = 'Publications';

    public ?array $data = [];

    public function mount(): void
    {
        $saved = Setting::where('key', 'publications')->first();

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
                            ->default('Workshops & Publications')
                            ->required(),
                        TextInput::make('banner_sub_title')
                            ->label('Banner Sub Title')
                            ->default('Workshops & Publications'),
                        TextInput::make('heading')
                            ->label('Heading')
                            ->default('Workshops & Publications'),
                        // ->required(),

                        FileUpload::make('banner_image')
                            ->label('Banner Image')
                            ->image()
                            ->directory('publications/banner')
                            ->maxSize(2048),
                    ]),

                // Publications List
                Section::make('Publications')
                    ->schema([
                        Repeater::make('publications')
                            ->label('Publication Items')
                            ->schema([
                                FileUpload::make('image')
                                    ->image()
                                    ->directory('publications/images')
                                    ->maxSize(2048),

                                TextInput::make('title')
                                    ->label('Publication Title')
                                    ->required(),
                                TextInput::make('slugs')
                                    ->required()
                                    ->unique()
                                    ->rules(['regex:/^[^\s]*$/'])
                                    ->validationMessages([
                                        'regex' => 'The slug cannot contain spaces.',
                                    ]),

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

                                TextInput::make('link')
                                    ->label('Learn More Link')
                                    // ->url()
                                    ->nullable(),
                                Select::make('slug')
                                    ->label('Project Type')
                                    ->options([
                                        'Current Project' => 'Current Project',
                                        'Past Project'    => 'Past Project',
                                    ])
                                    ->default('current')
                                    ->required(),

                                Select::make('project_category')
                                    ->label('Project Category')
                                    ->options(function () {
                                        $services = \App\Models\Setting::where('key', 'about')->value('value');

                                        if (!$services) {
                                            return [];
                                        }

                                        $services = json_decode($services, true);

                                        // Expecting structure like: ['items' => [ ['title' => 'Education Support'], ... ]]
                                        return collect($services['services'] ?? [])->mapWithKeys(function ($item) {
                                            return [$item['title'] => $item['title']];
                                        })->toArray();
                                    })
                                    ->required()
                                    ->placeholder('Select Project Category'),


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
            ['key' => 'publications'],
            ['value' => json_encode($data)]
        );

        Notification::make()
            ->title('Publications section saved successfully!')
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
