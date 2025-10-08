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
use Filament\Forms\Components\Grid;







class News extends Page implements Forms\Contracts\HasForms
{
    use Forms\Concerns\InteractsWithForms;
    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.pages.founder';
    protected static ?string $navigationLabel = 'News';

    public ?array $data = [];

    public function mount(): void
    {
        $saved = Setting::where('key', 'news')->first();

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
                        TextInput::make('banner_title')->label('Title')->required(),
                        Textarea::make('banner_subtitle')->label('Subtitle'),
                        FileUpload::make('banner_image')
                            ->label('Banner Image')
                            ->image()
                            ->directory('news/banner')
                            ->maxSize(2048),
                    ])
                    ->columns(1),

                Section::make('News Articles')
                    ->schema([
                        Repeater::make('articles')
                            ->schema([
                                TextInput::make('category')->required(),
                                TextInput::make('title')->required(),
                                TextInput::make('location')->nullable(),
                                TextInput::make('slug')
                                    ->required()
                                    ->unique()
                                    ->rules(['regex:/^[^\s]*$/'])
                                    ->validationMessages([
                                        'regex' => 'The slug cannot contain spaces.',
                                    ]),

                                RichEditor::make('excerpt')
                                    ->label('Excerpt')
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
                                Select::make('color')
                                    ->options([
                                        'red' => 'Red',
                                        'blue' => 'Blue',
                                        'yellow' => 'Yellow',
                                        'green' => 'Green',
                                    ]),
                                TextInput::make('read_more_link')->label('Read More Link')->default('#'),
                                FileUpload::make('image')
                                    ->label('Image')
                                    ->image()
                                    ->directory('news')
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

                Section::make('Newsletter Section')
                    ->schema([
                        TextInput::make('newsletter_heading')->label('Heading')->default('Stay Updated'),
                        Textarea::make('newsletter_text')->label('Text')->default('Subscribe to our newsletter...'),
                    ])
            ])
            ->statePath('data');
    }



    public function save(): void
    {
        $data = $this->form->getState();

        Setting::updateOrCreate(
            ['key' => 'news'],
            ['value' => json_encode($data)]
        );

        Notification::make()
            ->title('News section saved successfully!')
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
