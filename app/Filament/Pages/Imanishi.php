<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\DatePicker;
use Filament\Notifications\Notification;
use Filament\Actions;
use App\Models\Setting;

class Imanishi extends Page implements Forms\Contracts\HasForms
{
    use Forms\Concerns\InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-archive-box';
    protected static ?string $navigationLabel = 'Imanishi';
    protected static string $view = 'filament.pages.founder';

    public ?array $data = [];

    public function mount(): void
    {
        $saved = Setting::where('key', 'imanishi')->first();

        if ($saved && $saved->value) {
            $this->form->fill(json_decode($saved->value, true));
        }
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Main Title')
                    ->schema(
                        [
                            TextInput::make('hero_title')->label('Document Title')->required(),
                            Textarea::make('hero_subtitle')->label('Subtitle (optional)')->rows(2),
                        ]
                    ),

                Section::make('Main Documents Grid')
                    ->schema([
                        Repeater::make('imanishi')
                            ->schema([
                                TextInput::make('number')->label('Document Number')->required(),
                                DatePicker::make('date')->label('Published Date')->required(),
                                TextInput::make('type')->label('Document Type')->required(),
                                TextInput::make('title')->label('Document Title')->required(),
                                Textarea::make('subtitle')->label('Subtitle (optional)')->rows(2),
                                FileUpload::make('file')
                                    ->label('Document File')
                                    ->directory('documents/main')
                                    ->maxSize(10240)
                                    ->required(),
                            ])
                            ->orderable()
                            ->collapsible()
                            ->addActionLabel('Add Document'),
                    ]),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();

        Setting::updateOrCreate(
            ['key' => 'imanishi'],
            ['value' => json_encode($data)]
        );

        Notification::make()
            ->title('Imanishi section saved successfully!')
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
