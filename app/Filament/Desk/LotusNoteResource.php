<?php

namespace App\Filament\Desk;

use App\Filament\Desk\LotusNoteResource\Pages;
use App\Models\LotusNote;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class LotusNoteResource extends Resource
{
    protected static ?string $model = LotusNote::class;

    protected static ?string $navigationIcon = 'heroicon-o-book-open';

    protected static ?string $navigationLabel = 'Lotus';

    protected static ?string $modelLabel = 'Lotus Sutra Reader';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('chapter_name')->label('Chapter')->required()->maxLength(180),
                Forms\Components\TextInput::make('translation')->label('Translation')->required()->maxLength(180),
                Forms\Components\DatePicker::make('read_on')->label('Read'),
                Forms\Components\TextInput::make('discuss_line')->label('Line to discuss')->required()->maxLength(180),
                Forms\Components\TextInput::make('group_name')->label('Group')->required()->maxLength(180),
                Forms\Components\Toggle::make('discussed')->label('Discussed'),
                Forms\Components\Textarea::make('note')->label('Note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('chapter_name')->label('Chapter')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('translation')->label('Translation')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('read_on')->label('Read')->date()->sortable(),
                Tables\Columns\TextColumn::make('discuss_line')->label('Line to discuss')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('group_name')->label('Group')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('discussed')->label('Discussed')->boolean(),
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
