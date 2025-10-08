<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SettingResource\Pages;
use App\Filament\Resources\SettingResource\RelationManagers;
use App\Models\Setting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class SettingResource extends Resource
{
    protected static ?string $model = Setting::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('key')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->live()
                    ->columnSpanFull()
                    ->afterStateUpdated(function ($state, Forms\Set $set) {
                        $set('value', null);
                    })->readOnly(),

                Forms\Components\Group::make()
                    ->schema(function (Forms\Get $get) {
                        $key = $get('key');
                        if (!$key) return [];

                        return [self::getDynamicField($key)];
                    })
                    ->columnSpanFull()
                    ->live()
            ])->columns(12);
    }

    private static function getDynamicField(string $key): Forms\Components\Component
    {
        $label = ucfirst(str_replace('_', ' ', $key));

        return match (true) {
            // Image fields
            str_contains($key, 'header_logo') ||
                str_contains($key, 'footer_logo')

            =>
            Forms\Components\FileUpload::make('value')
                ->label($label)
                ->image()
                ->disk('public')
                ->directory('settings')
                ->visibility('public')
                ->maxSize(8192)
                ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/gif', 'image/webp']),

            // Rich text fields
            str_contains($key, 'about_page_description')

            =>
            Forms\Components\RichEditor::make('value')
                ->label($label)
                ->toolbarButtons([
                    'bold',
                    'italic',
                    'underline',
                    'link',
                    'bulletList',
                    'orderedList',
                    'h2',
                    'h3'
                ])
                ->columnSpanFull(),

            // Textarea fields
            str_contains($key, 'hero_description') ||
                str_contains($key, 'footer_description') || str_contains($key, 'address')

            =>
            Forms\Components\Textarea::make('value')
                ->label($label)
                ->rows(3)
                ->columnSpanFull(),

            // Map URL fields
            str_contains($key, 'map') =>
            Forms\Components\Textarea::make('value')
                ->label($label)
                ->placeholder('https://www.google.com/maps/embed?pb=...')
                ->helperText('Enter the Google Maps embed URL')
                ->rows(4)
                ->required()
                ->columnSpanFull(),

            // Quick Links with a title + repeater
            str_contains($key, 'quick_links')
            => Forms\Components\Group::make()
                ->schema([
                    Forms\Components\TextInput::make('value.title')
                        ->label('Section Title')
                        ->required()
                        ->default('Quick Links'),

                    Forms\Components\Repeater::make('value.links')
                        ->label('Links')
                        ->schema([
                            Forms\Components\TextInput::make('label')
                                ->label('Text')
                                ->required(),

                            Forms\Components\TextInput::make('url')
                                ->label('Link URL')
                            // ->required()
                            // ->url(),
                        ])
                        ->default([])
                        ->addActionLabel('Add New Link')
                        ->reorderable()
                        ->columns(2),
                ])
                ->columnSpanFull(),
            // Resources Links with title + repeater
            str_contains($key, 'resources_links')
            => Forms\Components\Group::make()
                ->schema([
                    Forms\Components\TextInput::make('value.title')
                        ->label('Section Title')
                        ->required()
                        ->default('Resources'),

                    Forms\Components\Repeater::make('value.links')
                        ->label('Links')
                        ->schema([
                            Forms\Components\TextInput::make('label')
                                ->label('Text')
                                ->required(),

                            Forms\Components\TextInput::make('url')
                                ->label('Link URL'),
                            // ->required()
                            // ->url(),
                        ])
                        ->default([])
                        ->addActionLabel('Add New Link')
                        ->reorderable()
                        ->columns(2),
                ])
                ->columnSpanFull(),
            str_contains($key, 'social_links')
            => Forms\Components\Group::make()
                ->schema([

                    Forms\Components\Repeater::make('value')
                        ->label('Social Links')
                        ->schema([
                            Forms\Components\TextInput::make('label')
                                ->label('Social Name')
                                ->required(),

                            Forms\Components\TextInput::make('url')
                                ->label('URL')
                                ->required()
                                ->url(),

                            Forms\Components\FileUpload::make('icon')
                                ->label('Icon (SVG or Image)')
                                ->disk('public')
                                ->directory('social_icons')
                                ->acceptedFileTypes(['image/svg+xml', 'image/png', 'image/jpeg', 'image/webp'])
                            // ->required(),
                        ])
                        ->default([])
                        ->addActionLabel('Add New Social Link')
                        ->reorderable()
                        ->columns(3),
                ])
                ->columnSpanFull(),
            str_contains($key, 'international_agencies')
            => Forms\Components\Group::make()
                ->schema([
                    Forms\Components\TextInput::make('value.title')
                        ->label('Section Title')
                        ->placeholder('Enter main title (e.g. "Our International Agencies")')
                        ->required(),
                    Forms\Components\Repeater::make('value.items')
                        ->label('International Agencies')
                        ->schema([
                            Forms\Components\FileUpload::make('icon')
                                ->label('Icon (SVG or Image)')
                                ->disk('public')
                                ->directory('icons')
                                ->acceptedFileTypes(['image/svg+xml', 'image/png', 'image/jpeg', 'image/webp'])
                            // ->required(),
                        ])
                        ->default([])
                        ->addActionLabel('Add New International Agencies')
                        ->reorderable(),
                ])
                ->columnSpanFull(),
            str_contains($key, 'strategic_partners')
            => Forms\Components\Group::make()
                ->schema([
                    Forms\Components\TextInput::make('value.title')
                        ->label('Section Title')
                        ->placeholder('Enter main title (e.g. "Our Strategic Partners")')
                        ->required(),
                    Forms\Components\Repeater::make('value.items')
                        ->label('Strategic Partners')
                        ->schema([
                            Forms\Components\FileUpload::make('icon')
                                ->label('Icon (SVG or Image)')
                                ->disk('public')
                                ->directory('icons')
                                ->acceptedFileTypes(['image/svg+xml', 'image/png', 'image/jpeg', 'image/webp'])
                            // ->required(),
                        ])
                        ->default([])
                        ->addActionLabel('Add New Strategic Partners')
                        ->reorderable(),
                ])
                ->columnSpanFull(),
            str_contains($key, 'policy_think_tank')
            => Forms\Components\Group::make()
                ->schema([
                    Forms\Components\TextInput::make('value.title')
                        ->label('Section Title')
                        ->placeholder('Enter main title (e.g. "Our Policy Think Tanks")')
                        ->required(),
                    Forms\Components\Repeater::make('value.items')
                        ->label('Policy Think Tank')
                        ->schema([
                            Forms\Components\FileUpload::make('icon')
                                ->label('Icon (SVG or Image)')
                                ->disk('public')
                                ->directory('icons')
                                ->acceptedFileTypes(['image/svg+xml', 'image/png', 'image/jpeg', 'image/webp'])
                            // ->required(),
                        ])
                        ->default([])
                        ->addActionLabel('Add New Policy Think Tank')
                        ->reorderable(),
                ])
                ->columnSpanFull(),

            str_contains($key, 'project_category')
            => Forms\Components\Group::make()
                ->schema([

                    // Repeater for projects under this category
                    Forms\Components\Repeater::make('value.items')
                        ->label('Project / Research Items')
                        ->schema([
                            Forms\Components\TextInput::make('title')
                                ->label('Project / Research Title')
                                ->required(),


                        ])
                        ->default([])
                        ->addActionLabel('Add New Project / Research')
                        ->reorderable(),
                ])
                ->columnSpanFull(),
            // President Message
            str_contains($key, 'president_message') =>
            Forms\Components\Group::make()
                ->schema([
                    Forms\Components\FileUpload::make('value.image')
                        ->label('President Image')
                        ->image()
                        ->disk('public')
                        ->directory('settings/president')
                        ->visibility('public')
                        ->maxSize(8192)
                        ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                        ->columnSpanFull(),
                    Forms\Components\TextInput::make('value.main_title')
                        ->label('Main Title')
                        ->default('Message from the President')
                        ->required(),

                    Forms\Components\TextInput::make('value.greeting_title')
                        ->label('Greeting Title')
                        ->default('Greetings and Warm Welcome to JUAAN!')
                        ->required(),

                    Forms\Components\TextInput::make('value.namaste')
                        ->label('Namaste / Japanese Greeting')
                        ->default('Namaste こんにちは'),

                    Forms\Components\TextInput::make('value.salutation')
                        ->label('Salutation')
                        ->default('Dear Esteemed Alumni,'),

                    Forms\Components\RichEditor::make('value.body')
                        ->label('Message Body')
                        ->toolbarButtons([
                            'bold',
                            'italic',
                            'underline',
                            'link',
                            'bulletList',
                            'orderedList',
                            'h2',
                            'h3'
                        ])
                        ->columnSpanFull()
                        ->required(),
                ])
                ->columnSpanFull(),


            // Terms & Conditions (Repeater)
            str_contains($key, 'terms_conditions') =>
            Forms\Components\Repeater::make('value')
                ->label($label)
                ->schema([
                    Forms\Components\Textarea::make('term')
                        ->label('Condition')
                        ->rows(2)
                        ->required(),
                ])
                ->default([])
                ->addActionLabel('Add Term')
                ->reorderable()
                ->columnSpanFull(),




            default =>
            Forms\Components\TextInput::make('value')
                ->label($label)
                ->required()
        };
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('key')
                    ->searchable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSettings::route('/'),
            'create' => Pages\CreateSetting::route('/create'),
            'edit' => Pages\EditSetting::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return parent::getEloquentQuery()->whereNotIn('key', [
            'homepage_banners',
            'intro_welcome_text',
            'intro_title',
            'intro_description',
            'intro_image',
            'intro_offers_title',
            'intro_offers',
            'intro_quote',
            'intro_highlights',
            'service_welcome_text',
            'service_title',
            'service_description',
            'services'
        ]);
    }
}
