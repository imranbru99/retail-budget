<?php

namespace App\Filament\Books;

use App\Filament\Books\RetailBudgetRecordResource\Pages;
use App\Models\RetailBudgetRecord;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class RetailBudgetRecordResource extends Resource
{
    protected static ?string $model = RetailBudgetRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Retail Budget';

    protected static ?string $modelLabel = 'Retail Budget';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('budget_name')->label('Budget name')->required()->maxLength(180),
                Forms\Components\TextInput::make('period_label')->label('Period')->required()->maxLength(180),
                Forms\Components\TextInput::make('planned_amt')->label('Planned')->numeric(),
                Forms\Components\TextInput::make('variance_amt')->label('Variance')->numeric(),
                Forms\Components\TextInput::make('owner_name')->label('Owner')->required()->maxLength(180),
                Forms\Components\TextInput::make('sequence_no')->label('Sequence')->numeric(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('budget_name')->label('Budget name')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('period_label')->label('Period')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('planned_amt')->label('Planned')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('variance_amt')->label('Variance')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('owner_name')->label('Owner')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('sequence_no')->label('Sequence')->searchable()->sortable(),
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
