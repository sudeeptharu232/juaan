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



class Founder extends Page implements Forms\Contracts\HasForms
{
    use Forms\Concerns\InteractsWithForms;
    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.pages.founder';
    protected static ?string $navigationLabel = 'Founder';

    public ?array $data = [];

    public function mount(): void
    {
        $saved = Setting::where('key', 'founder')->first();

        if ($saved && $saved->value) {
            $this->form->fill(json_decode($saved->value, true));
        }
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Main Information')
                    ->schema([
                        TextInput::make('title')
                            ->label('Title')
                            ->default('ABOUT RAUNAK BASKOTA')
                            ->required(),

                        TextInput::make('sub_title')
                            ->label('Sub Title')
                            ->default('Meet the Founder of MSK Global')
                            ->required(),

                        TextInput::make('tagline')
                            ->label('Description Heading')
                            ->default('Bridging Japan and Nepal Through Business Innovation'),

                        RichEditor::make('description')
                            ->label('Description'),
                        FileUpload::make('image')
                            ->label('Image')
                            ->image()
                            ->directory('networks/founder')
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
                    ])
                    ->columns(1),

                Section::make('Professional Strengths')
                    ->schema([
                        Repeater::make('strengths')
                            ->label('Strengths')
                            ->schema([
                                TextInput::make('strength')
                                    ->label('Strength')
                                    ->required(),
                            ])
                            ->columns(1)

                    ]),

                Section::make('Key Professional Experience')
                    ->schema([
                        Repeater::make('experiences')
                            ->label('Experiences')
                            ->schema([
                                Forms\Components\DatePicker::make('start_date')
                                    ->label('Start Date')
                                    ->displayFormat('M Y')
                                    ->required(),

                                Toggle::make('is_present')
                                    ->label('Present')
                                    ->default(false)
                                    ->reactive(),

                                Forms\Components\DatePicker::make('end_date')
                                    ->label('End Date')
                                    ->displayFormat('M Y')
                                    ->disabled(fn(callable $get) => $get('is_present') === true)
                                    ->visible(fn(callable $get) => $get('is_present') === false),

                                TextInput::make('title')
                                    ->label('Title/Designation')


                                    ->required(),
                                TextInput::make('details')
                                    ->label('Details')
                                    ->required(),
                            ])
                            ->columns(1)

                    ]),

                Section::make('Networks in Action')
                    ->schema([
                        TextInput::make('network_heading')
                            ->label('Network In Action Heading'),
                        Repeater::make('networks')
                            ->label('Networks In Action')
                            ->schema([
                                Forms\Components\TextInput::make('caption')
                                    ->label('Image Caption')
                                    ->required(),

                                FileUpload::make('image')
                                    ->label('Image')
                                    ->image()
                                    ->directory('networks/network')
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
                            ])
                            ->columns(1)

                    ]),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();

        Setting::updateOrCreate(
            ['key' => 'founder'],
            ['value' => json_encode($data)]
        );

        Notification::make()
            ->title('Founder section saved successfully!')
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
