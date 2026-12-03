<?php

namespace App\Filament\Books;

use App\Filament\Books\BusinessHrRecordResource\Pages;
use App\Models\BusinessHrRecord;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class BusinessHrRecordResource extends Resource
{
    protected static ?string $model = BusinessHrRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Business HR';

    protected static ?string $modelLabel = 'Business HR';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('job_title')->label('Job title')->required()->maxLength(180),
                Forms\Components\DateTimePicker::make('booked_for')->label('Booked for'),
                Forms\Components\TextInput::make('charge_amt')->label('Charge')->numeric(),
                Forms\Components\TextInput::make('quantity_count')->label('Quantity')->numeric(),
                Forms\Components\DateTimePicker::make('window_end')->label('Window end'),
                Forms\Components\TextInput::make('external_ref')->label('External reference')->required()->maxLength(180),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('job_title')->label('Job title')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('booked_for')->label('Booked for')->date()->sortable(),
                Tables\Columns\TextColumn::make('charge_amt')->label('Charge')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('quantity_count')->label('Quantity')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('window_end')->label('Window end')->date()->sortable(),
                Tables\Columns\TextColumn::make('external_ref')->label('External reference')->searchable()->sortable(),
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
