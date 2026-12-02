<?php

namespace App\Filament\Desk;

use App\Filament\Desk\PurchaseOrderResource\Pages;
use App\Models\PurchaseOrder;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PurchaseOrderResource extends Resource
{
    protected static ?string $model = PurchaseOrder::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $navigationLabel = 'POs';

    protected static ?string $modelLabel = 'Purchase Orders';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('number')->label('PO')->required()->maxLength(180),
                Forms\Components\TextInput::make('supplier')->label('Supplier')->required()->maxLength(180),
                Forms\Components\TextInput::make('total')->label('Total')->numeric(),
                Forms\Components\Toggle::make('arrived')->label('Arrived'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('number')->label('PO')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('supplier')->label('Supplier')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('total')->label('Total')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('arrived')->label('Arrived')->boolean(),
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
