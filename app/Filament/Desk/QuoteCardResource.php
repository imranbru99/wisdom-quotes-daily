<?php

namespace App\Filament\Desk;

use App\Filament\Desk\QuoteCardResource\Pages;
use App\Models\QuoteCard;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class QuoteCardResource extends Resource
{
    protected static ?string $model = QuoteCard::class;

    protected static ?string $navigationIcon = 'heroicon-o-bookmark';

    protected static ?string $navigationLabel = 'Quotes';

    protected static ?string $modelLabel = 'Wisdom Quotes Daily';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('quote_line')->label('Line')->required()->maxLength(180),
                Forms\Components\TextInput::make('source_name')->label('Source')->required()->maxLength(180),
                Forms\Components\DatePicker::make('shown_on')->label('Shown'),
                Forms\Components\Toggle::make('verified')->label('Wording verified'),
                Forms\Components\Select::make('tradition')->label('Tradition')->options(['theravada' => 'Theravada', 'mahayana' => 'Mahayana', 'modern' => 'Modern'])->required(),
                Forms\Components\Toggle::make('share')->label('Share'),
                Forms\Components\Textarea::make('note')->label('Note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('quote_line')->label('Line')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('source_name')->label('Source')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('shown_on')->label('Shown')->date()->sortable(),
                Tables\Columns\IconColumn::make('verified')->label('Wording verified')->boolean(),
                Tables\Columns\TextColumn::make('tradition')->label('Tradition')->badge()->searchable(),
                Tables\Columns\IconColumn::make('share')->label('Share')->boolean(),
                Tables\Columns\TextColumn::make('note')->label('Note')->limit(40)->toggleable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRecords::route('/'),
            'create' => Pages\CreateRecord::route('/create'),
            'edit' => Pages\EditRecord::route('/{record}/edit'),
        ];
    }
}
