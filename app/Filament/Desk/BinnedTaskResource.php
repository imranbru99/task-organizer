<?php

namespace App\Filament\Desk;

use App\Filament\Desk\BinnedTaskResource\Pages;
use App\Models\BinnedTask;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class BinnedTaskResource extends Resource
{
    protected static ?string $model = BinnedTask::class;

    protected static ?string $navigationIcon = 'heroicon-o-squares-2x2';

    protected static ?string $navigationLabel = 'Bins';

    protected static ?string $modelLabel = 'Task Organizer';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('task')->label('Task')->required()->maxLength(180),
                Forms\Components\TextInput::make('bin_name')->label('Bin')->required()->maxLength(180),
                Forms\Components\Toggle::make('pinned')->label('Pinned'),
                Forms\Components\Textarea::make('bin_note')->label('Why this bin')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('task')->label('Task')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('bin_name')->label('Bin')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('pinned')->label('Pinned')->boolean(),
                Tables\Columns\TextColumn::make('bin_note')->label('Why this bin')->limit(40)->toggleable(),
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
