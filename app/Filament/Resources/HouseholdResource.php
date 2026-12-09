<?php

namespace App\Filament\Resources;

use App\Filament\Resources\HouseholdResource\Pages;
use App\Filament\Resources\HouseholdResource\RelationManagers;
use App\Models\Household;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;

class HouseholdResource extends Resource
{
    protected static ?string $model = Household::class;

    protected static ?string $navigationIcon = 'heroicon-o-home';

    protected static ?string $navigationGroup = 'Community Management';

    protected static ?string $navigationLabel = 'Households';

    protected static ?string $modelLabel = 'Household';

    protected static ?string $pluralModelLabel = 'Households';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([

                Forms\Components\Section::make('Household Information')
                    ->description('Enter the basic information of the household.')
                    ->schema([

                        Forms\Components\TextInput::make('household_number')
                            ->label('Household Number')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),

                        Forms\Components\TextInput::make('household_head')
                            ->label('Household Head')
                            ->required()
                            ->maxLength(255),

                        Forms\Components\Textarea::make('address')
                            ->required()
                            ->rows(2)
                            ->columnSpanFull(),

                        Forms\Components\TextInput::make('purok')
                            ->label('Purok')
                            ->maxLength(255),

                        Forms\Components\TextInput::make('barangay')
                            ->maxLength(255),

                        Forms\Components\TextInput::make('contact_number')
                            ->label('Contact Number')
                            ->tel()
                            ->maxLength(20),

                    ])
                    ->columns(2),

                Forms\Components\Section::make('Additional Information')
                    ->schema([

                        Forms\Components\Textarea::make('notes')
                            ->label('Notes')
                            ->rows(3)
                            ->columnSpanFull(),

                    ]),

            ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([

                Section::make('Household Information')
                    ->schema([

                        TextEntry::make('household_number')
                            ->label('Household Number'),

                        TextEntry::make('household_head')
                            ->label('Household Head'),

                        TextEntry::make('address')
                            ->label('Address'),

                        TextEntry::make('purok')
                            ->label('Purok'),

                        TextEntry::make('barangay')
                            ->label('Barangay'),

                        TextEntry::make('contact_number')
                            ->label('Contact Number')
                            ->placeholder('Not provided'),

                        TextEntry::make('residents_count')
                            ->label('Total Residents')
                            ->state(fn (Household $record) =>
                                $record->residents()->count()
                            ),

                        TextEntry::make('notes')
                            ->label('Additional Notes')
                            ->placeholder('No additional notes'),

                    ])
                    ->columns(2),

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                Tables\Columns\TextColumn::make('household_number')
                    ->label('Household No.')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('household_head')
                    ->label('Household Head')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('address')
                    ->searchable()
                    ->limit(30),

                Tables\Columns\TextColumn::make('purok')
                    ->label('Purok')
                    ->searchable(),

                Tables\Columns\TextColumn::make('barangay')
                    ->searchable(),

                Tables\Columns\TextColumn::make('residents_count')
                    ->label('Total Residents')
                    ->counts('residents')
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Date Registered')
                    ->date()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

            ])

            ->actions([

                Tables\Actions\ViewAction::make()
                    ->modalHeading('Household Details')
                    ->modalWidth('4xl'),

                Tables\Actions\EditAction::make(),

                Tables\Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->visible(fn (Household $record): bool =>
                        ! $record->residents()->exists()
                    ),

            ])

            ->bulkActions([])
            ->defaultSort('created_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\ResidentsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListHouseholds::route('/'),
            'create' => Pages\CreateHousehold::route('/create'),
            'edit' => Pages\EditHousehold::route('/{record}/edit'),
        ];
    }
}
