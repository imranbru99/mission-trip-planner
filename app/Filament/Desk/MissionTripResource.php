<?php

namespace App\Filament\Desk;

use App\Filament\Desk\MissionTripResource\Pages;
use App\Models\MissionTrip;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class MissionTripResource extends Resource
{
    protected static ?string $model = MissionTrip::class;

    protected static ?string $navigationIcon = 'heroicon-o-globe-alt';

    protected static ?string $navigationLabel = 'Trips';

    protected static ?string $modelLabel = 'Mission Trip Planner';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('team_name')->label('Team')->required()->maxLength(180),
                Forms\Components\TextInput::make('city_sent')->label('City')->required()->maxLength(180),
                Forms\Components\DatePicker::make('departs_on')->label('Departs'),
                Forms\Components\TextInput::make('funds_open')->label('Funds still open')->numeric(),
                Forms\Components\TextInput::make('team_size')->label('Team size')->numeric(),
                Forms\Components\Toggle::make('cleared')->label('Travel cleared'),
                Forms\Components\Textarea::make('briefing')->label('Briefing')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('team_name')->label('Team')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('city_sent')->label('City')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('departs_on')->label('Departs')->date()->sortable(),
                Tables\Columns\TextColumn::make('funds_open')->label('Funds still open')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('team_size')->label('Team size')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('cleared')->label('Travel cleared')->boolean(),
                Tables\Columns\TextColumn::make('briefing')->label('Briefing')->limit(40)->toggleable(),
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
