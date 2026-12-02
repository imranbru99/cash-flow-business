<?php

namespace App\Filament\Desk;

use App\Filament\Desk\BizCashWeekResource\Pages;
use App\Models\BizCashWeek;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class BizCashWeekResource extends Resource
{
    protected static ?string $model = BizCashWeek::class;

    protected static ?string $navigationIcon = 'heroicon-o-banknotes';

    protected static ?string $navigationLabel = 'Cash';

    protected static ?string $modelLabel = 'Cash Flow Business';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\DatePicker::make('week_of')->label('Week'),
                Forms\Components\TextInput::make('in_amount')->label('In')->numeric(),
                Forms\Components\TextInput::make('out_amount')->label('Out')->numeric(),
                Forms\Components\Textarea::make('note')->label('Note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('week_of')->label('Week')->date()->sortable(),
                Tables\Columns\TextColumn::make('in_amount')->label('In')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('out_amount')->label('Out')->searchable()->sortable(),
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
