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

class Benefits extends Page implements Forms\Contracts\HasForms
{
    use Forms\Concerns\InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-gift';
    protected static ?string $navigationLabel = 'Member Benefits';
    protected static string $view = 'filament.pages.founder';

    public ?array $data = [];

    public function mount(): void
    {
        $saved = Setting::where('key', 'benefits')->first();

        if ($saved && $saved->value) {
            $this->form->fill(json_decode($saved->value, true));
        }
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([

                Section::make('Benefits Overview')
                    ->schema([
                        TextInput::make('section_title')
                            ->label('Section Title')
                            ->default('Exclusive Benefits for JUAAN Members')
                            ->required(),
                        Textarea::make('section_description')
                            ->label('Section Description')
                            ->default('As a valued member of the Japanese Universities Alumni Association Nepal (JUAAN), enjoy exclusive discounts and special offers from our trusted partner companies.')
                            ->rows(3),
                    ])
                    ->columns(1),

                Section::make('Benefits Grid')
                    ->schema([
                        Repeater::make('benefits')
                            ->schema([
                                FileUpload::make('logo')
                                    ->label('Company Logo')
                                    ->image()
                                    ->directory('benefits/logos')
                                    ->maxSize(2048),
                                TextInput::make('company_name')->required(),
                                TextInput::make('company_type')->label('Company Type'),
                                TextInput::make('benefit_title')->label('Benefit Title')->required(),
                                Textarea::make('benefit_details')->label('Benefit Details')->rows(2),
                                TextInput::make('code_label')->label('Code Label')->default('Promo Code:'),
                                TextInput::make('code_value')->label('Code Value')->required(),
                            ])
                            ->columns(2)
                            ->collapsible()
                            ->addActionLabel('Add Benefit'),
                    ]),

                Section::make('How to Use Benefits')
                    ->schema([
                        TextInput::make('second_title')
                            ->label('Title')
                            ->default('Exclusive Benefits for JUAAN Members')
                            ->required(),
                      
                        Repeater::make('steps')
                            ->schema([
                                TextInput::make('step_number')->label('Step Number')->numeric()->required(),
                                TextInput::make('title')->label('Step Title')->required(),
                                Textarea::make('description')->label('Step Description')->rows(2)->required(),
                            ])
                            ->orderable()
                            ->columns(2)
                            ->collapsible()
                            ->addActionLabel('Add Step'),
                    ]),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();

        Setting::updateOrCreate(
            ['key' => 'benefits'],
            ['value' => json_encode($data)]
        );

        Notification::make()
            ->title('Benefits section saved successfully!')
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
