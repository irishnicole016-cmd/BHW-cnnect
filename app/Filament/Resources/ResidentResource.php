<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ResidentResource\Pages;
use App\Models\Resident;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Infolists\Infolist;
use Filament\Infolists;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use pxlrbt\FilamentExcel\Actions\Tables\ExportAction;
use pxlrbt\FilamentExcel\Exports\ExcelExport;

class ResidentResource extends Resource
{
    protected static ?string $model = Resident::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationGroup = 'Community Management';

    protected static ?string $navigationLabel = 'Residents';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([

            Forms\Components\Section::make('Personal Information')
                ->description('Enter the resident personal details.')
                ->schema([
                    Forms\Components\TextInput::make('first_name')
                        ->required()
                        ->maxLength(255),

                    Forms\Components\TextInput::make('middle_name')
                        ->maxLength(255),

                    Forms\Components\TextInput::make('last_name')
                        ->required()
                        ->maxLength(255),

                    Forms\Components\TextInput::make('suffix')
                        ->maxLength(20),

                    Forms\Components\DatePicker::make('birth_date')
                        ->required()
                        ->native(false)
                        ->maxDate(now()),

                    Forms\Components\Select::make('sex')
                        ->options([
                            'Male' => 'Male',
                            'Female' => 'Female',
                        ])
                        ->required(),

                    Forms\Components\Select::make('civil_status')
                        ->options([
                            'Single' => 'Single',
                            'Married' => 'Married',
                            'Widowed' => 'Widowed',
                            'Separated' => 'Separated',
                        ]),

                    Forms\Components\TextInput::make('occupation')
                        ->maxLength(255),
                ])
                ->columns(2),

            Forms\Components\Section::make('Household Information')
                ->description('Connect the resident to a registered household.')
                ->schema([
                    Forms\Components\Select::make('household_id')
                        ->label('Household')
                        ->relationship('household', 'household_number')
                        ->searchable()
                        ->preload()
                        ->required(),

                    Forms\Components\TextInput::make('address')
                        ->maxLength(255),

                    Forms\Components\TextInput::make('contact_number')
                        ->tel()
                        ->maxLength(20),

                    Forms\Components\TextInput::make('emergency_contact')
                        ->maxLength(255),
                ])
                ->columns(2),

            Forms\Components\Section::make('Additional Information')
                ->schema([
                    Forms\Components\Textarea::make('notes')
                        ->rows(4)
                        ->columnSpanFull(),
                ]),
        ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist->schema([

            Infolists\Components\Section::make('Personal Information')
                ->schema([
                    Infolists\Components\TextEntry::make('first_name'),
                    Infolists\Components\TextEntry::make('middle_name')
                        ->placeholder('Not provided'),
                    Infolists\Components\TextEntry::make('last_name'),
                    Infolists\Components\TextEntry::make('suffix')
                        ->placeholder('None'),
                    Infolists\Components\TextEntry::make('birth_date')
                        ->date(),
                    Infolists\Components\TextEntry::make('sex')
                        ->badge(),
                    Infolists\Components\TextEntry::make('civil_status')
                        ->placeholder('Not provided'),
                    Infolists\Components\TextEntry::make('occupation')
                        ->placeholder('Not provided'),
                ])
                ->columns(2),

            Infolists\Components\Section::make('Household Information')
                ->schema([
                    Infolists\Components\TextEntry::make('household.household_number')
                        ->label('Household Number'),
                    Infolists\Components\TextEntry::make('address')
                        ->placeholder('Not provided'),
                    Infolists\Components\TextEntry::make('contact_number')
                        ->placeholder('Not provided'),
                    Infolists\Components\TextEntry::make('emergency_contact')
                        ->placeholder('Not provided'),
                ])
                ->columns(2),

            Infolists\Components\Section::make('Additional Information')
                ->schema([
                    Infolists\Components\TextEntry::make('notes')
                        ->placeholder('No additional notes.')
                        ->columnSpanFull(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('first_name')
                    ->label('First Name')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('last_name')
                    ->label('Last Name')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('birth_date')
                    ->date()
                    ->sortable(),

                Tables\Columns\TextColumn::make('sex')
                    ->badge()
                    ->color(fn (string $state): string =>
                        $state === 'Male' ? 'info' : 'success'
                    ),

                Tables\Columns\TextColumn::make('household.household_number')
                    ->label('Household No.')
                    ->searchable(),

                Tables\Columns\TextColumn::make('contact_number')
                    ->label('Contact Number')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->date()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])

            ->filters([
                Tables\Filters\SelectFilter::make('sex')
                    ->options([
                        'Male' => 'Male',
                        'Female' => 'Female',
                    ]),

                Tables\Filters\SelectFilter::make('civil_status')
                    ->options([
                        'Single' => 'Single',
                        'Married' => 'Married',
                        'Widowed' => 'Widowed',
                        'Separated' => 'Separated',
                    ]),
            ])

            ->headerActions([
                ExportAction::make()
                    ->exports([
                        ExcelExport::make()->fromTable(),
                    ]),
            ])

            ->actions([
                Tables\Actions\ViewAction::make(),

                Tables\Actions\EditAction::make(),

                Tables\Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->disabled(fn (Resident $record): bool =>
                        $record->healthVisits()->exists() ||
                        $record->vaccinations()->exists() ||
                        $record->followUps()->exists() ||
                        $record->homeVisits()->exists()
                    ),
            ])

            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    // Individual deletion is safer for resident records.
                ]),
            ])

            ->defaultSort('last_name')
            ->striped()
            ->paginated([10, 25, 50]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListResidents::route('/'),
            'create' => Pages\CreateResident::route('/create'),
            'edit' => Pages\EditResident::route('/{record}/edit'),
        ];
    }
}
