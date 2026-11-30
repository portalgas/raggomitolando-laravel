<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PageResource\Pages;
use App\Filament\Forms\Components\GrapesJsBodyField;
use App\Models\Page;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Form;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use Lunar\Admin\Support\Forms\Components\TranslatedText;
use Filament\Forms\Components\Tabs;
use Lunar\Models\Language;

class PageResource extends Resource
{
    protected static ?string $model = Page::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $navigationGroup = 'CMS';

    protected static ?string $navigationLabel = 'Pagine';

    protected static ?string $modelLabel = 'Pagina';

    protected static ?string $pluralModelLabel = 'Pagine';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Section::make('Contenuto Pagina')
                ->schema([
                    TranslatedText::make('title')
                        ->label('Titolo')
                        ->required()
                        ->live(onBlur: true)
                        ->afterStateUpdated(function (?array $state, Set $set, ?Page $record) {
                            if ($record || ! $state) {
                                return;
                            }
                            $defaultLocale = config('app.locale', 'it');
                            $title = $state[$defaultLocale] ?? reset($state) ?: '';
                            if ($title) {
                                $set('slug', Str::slug($title));
                            }
                        }),

                    TextInput::make('slug')
                        ->label('Slug URL')
                        ->required()
                        ->unique(ignoreRecord: true)
                        ->helperText('Esempio: chi-siamo (diventerà tuosito.it/chi-siamo)'),

                    Tabs::make('Contenuto Multilingua')
                    ->tabs(
                        Language::all()->map(
                            fn (Language $language) => Tabs\Tab::make($language->name)
                                ->schema([
                                    RichEditor::make("content.{$language->code}")
                                        ->label("Testo Pagina ({$language->name})")
                                        ->columnSpanFull(),
                                ])
                        )->toArray()
                    )
                    ->columnSpanFull(),

                    Toggle::make('is_published')
                        ->label('Pubblicata')
                        ->default(true),
                ]),

            Section::make('Contenuto visuale (Body)')->schema([
                    GrapesJsBodyField::make('body')
                        ->label('Corpo pagina')
                        ->columnSpanFull(),
    
                    Hidden::make('gjs_css'),
                    Hidden::make('gjs_data'),
                ]),


            Section::make('SEO')
                ->collapsed()
                ->schema([
                    TextInput::make('meta_title')
                        ->label('Meta Title')
                        ->maxLength(70),

                    Textarea::make('meta_description')
                        ->label('Meta Description')
                        ->rows(3)
                        ->maxLength(160),
                ]),
                
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Titolo')
                    ->formatStateUsing(fn (Page $record) => $record->translate('title'))
                    ->searchable(),

                Tables\Columns\TextColumn::make('slug')
                    ->label('URL')
                    ->prefix('/')
                    ->searchable(),

                Tables\Columns\IconColumn::make('is_published')
                    ->label('Pubblicata')
                    ->boolean(),

                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Aggiornata il')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPages::route('/'),
            'create' => Pages\CreatePage::route('/create'),
            'edit' => Pages\EditPage::route('/{record}/edit'),
        ];
    }
}