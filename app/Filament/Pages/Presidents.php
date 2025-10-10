<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Section;
use Filament\Notifications\Notification;
use Filament\Actions;
use App\Models\Setting;

class Presidents extends Page implements Forms\Contracts\HasForms
{
    use Forms\Concerns\InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-users';
    protected static ?string $navigationLabel = 'Past Presidents';
    protected static string $view = 'filament.pages.founder';

    public ?array $data = [];

    public function mount(): void
    {
        $saved = Setting::where('key', 'presidents')->first();
        if ($saved && $saved->value) {
            $this->form->fill(json_decode($saved->value, true));
        }
    }

    public function form(Form $form): Form
    {
        return $form->schema([
          
            Section::make('Presidents')
                ->schema([
                     TextInput::make('title')->required(),
                     TextInput::make('subtitle'),
                     
                    Repeater::make('presidents')
                        ->schema([
                             TextInput::make('slug')
                                    ->required()
                                    ->unique()
                                    ->rules(['regex:/^[^\s]*$/'])
                                    ->validationMessages([
                                        'regex' => 'The slug cannot contain spaces.',
                                    ]),
                            TextInput::make('name')->required(),
                            // TextInput::make('tenure')->placeholder('for example: 2022-2024, 2024-present'),
                            FileUpload::make('image')
                                ->directory('images/presidents')
                                ->image()
                                ->maxSize(2048),
                            TextInput::make('education')->label('Educational Background'),
                            TextInput::make('profession')->label('Professional Background'),

                            TextInput::make('start_year')
                                ->label('Start Year')
                                ->numeric()
                                ->required(),
                            TextInput::make('end_year')
                                ->label('End Year')
                                ->numeric()
                                ->nullable()
                                ->helperText('Leave empty if ongoing'),
                            Repeater::make('achievements')
                                ->schema([
                                    TextInput::make('achievement')->label('Achievement'),
                                ])
                                ->addActionLabel('Add Achievement'),
                            Textarea::make('description')->rows(4),

                        ])
                        ->orderable()
                        ->addActionLabel('Add President'),
                ]),
        ])->statePath('data');
    }

    public function save(): void
    {
        Setting::updateOrCreate(
            ['key' => 'presidents'],
            ['value' => json_encode($this->form->getState())]
        );

        Notification::make()
            ->title('Presidents data updated successfully!')
            ->success()
            ->send();
    }

    public function getFormActions(): array
    {
        return [
            Actions\Action::make('save')
                ->label('Save')
                ->color('primary')
                ->submit('save'),
        ];
    }
}
