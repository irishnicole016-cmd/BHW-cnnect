<?php

namespace App\Filament\Resources;

use App\Filament\Resources\VaccinationResource\Pages;
use App\Models\Vaccination;
use App\Models\Resident;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;

class VaccinationResource extends Resource
{
    protected static ?string $model = Vaccination::class;

    protected static ?string $navigationIcon = 'heroicon-o-shield-check';

    protected static ?string $navigationGroup = 'Health Monitoring';

    protected static ?string $navigationLabel = 'Vaccinations';

    protected static ?string $modelLabel = 'Vaccination Record';

    protected static ?string $pluralModelLabel = 'Vaccination Records';

    // VACCINE CATEGORIES

    public static function getCategoryOptions(): array
    {
        return [
            'Infant and Childhood' => 'Infant and Childhood',
            'School-Based Immunization' => 'School-Based Immunization',
            'Maternal Immunization' => 'Maternal Immunization',
            'Adult Immunization' => 'Adult Immunization',
            'Catch-up Immunization' => 'Catch-up Immunization',
            'Other / Special Programs' => 'Other / Special Programs',
        ];
    }

    // AVAILABLE VACCINES

    public static function getVaccineOptions(): array
    {
        return [
            'BCG' => 'BCG',
            'Hepatitis B' => 'Hepatitis B',
            'Pentavalent (DPT-HepB-Hib)' => 'Pentavalent (DPT-HepB-Hib)',
            'Oral Polio Vaccine (OPV)' => 'Oral Polio Vaccine (OPV)',
            'Inactivated Polio Vaccine (IPV)' => 'Inactivated Polio Vaccine (IPV)',
            'Pneumococcal Conjugate Vaccine (PCV)' => 'Pneumococcal Conjugate Vaccine (PCV)',
            'Measles, Mumps, Rubella (MMR)' => 'Measles, Mumps, Rubella (MMR)',
            'Measles-Rubella (MR)' => 'Measles-Rubella (MR)',
            'Tetanus-Diphtheria (Td)' => 'Tetanus-Diphtheria (Td)',
            'Human Papillomavirus (HPV)' => 'Human Papillomavirus (HPV)',
            'Influenza' => 'Influenza',
            'Pneumococcal' => 'Pneumococcal',
            'COVID-19' => 'COVID-19',
            'Other (Specify in Notes)' => 'Other (Specify in Notes)',
        ];
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([

                Forms\Components\Section::make('Resident Information')
                    ->description('Select the resident receiving the vaccination.')
                    ->schema([

                        Forms\Components\Select::make('resident_id')
                            ->label('Resident')
                            ->relationship('resident', 'first_name')
                            ->getOptionLabelFromRecordUsing(
                                fn (Resident $record) =>
                                    "{$record->first_name} {$record->last_name}"
                            )
                            ->searchable(['first_name', 'last_name'])
                            ->preload()
                            ->required(),

                    ]),

                Forms\Components\Section::make('Vaccination Details')
                    ->description('Specify the vaccine and administration details.')
                    ->schema([

                        Forms\Components\Select::make('vaccine_category')
                            ->label('Vaccine Category')
                            ->options(self::getCategoryOptions())
                            ->searchable()
                            ->required(),

                        Forms\Components\Select::make('vaccine_name')
                            ->label('Vaccine Name')
                            ->options(self::getVaccineOptions())
                            ->searchable()
                            ->required(),

                        Forms\Components\TextInput::make('dose')
                            ->label('Dose Number')
                            ->placeholder('e.g. First Dose, Second Dose, Booster')
                            ->required()
                            ->maxLength(100),

                        Forms\Components\DatePicker::make('vaccination_date')
                            ->label('Date Administered')
                            ->native(false)
                            ->maxDate(now())
                            ->required(),

                        Forms\Components\DatePicker::make('next_dose_date')
                            ->label('Next Dose Date')
                            ->native(false)
                            ->minDate(fn (Forms\Get $get) =>
                                $get('vaccination_date') ?: now()
                            ),

                        Forms\Components\TextInput::make('batch_number')
                            ->label('Batch / Lot Number')
                            ->placeholder('Enter vaccine batch number')
                            ->maxLength(255),

                        Forms\Components\Select::make('status')
                            ->options([
                                'Completed' => 'Completed',
                                'Pending' => 'Pending',
                                'Missed' => 'Missed',
                            ])
                            ->required()
                            ->default('Completed'),

                    ])
                    ->columns(2),

                Forms\Components\Section::make('Administration Information')
                    ->schema([

                        Forms\Components\TextInput::make('administered_by')
                            ->label('Administered By')
                            ->maxLength(255),

                        Forms\Components\TextInput::make('health_facility')
                            ->label('Health Facility')
                            ->placeholder('e.g. Barangay Health Center')
                            ->maxLength(255),

                        Forms\Components\Textarea::make('notes')
                            ->label('Additional Notes')
                            ->rows(3)
                            ->columnSpanFull(),

                    ])
                    ->columns(2),

            ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([

                Section::make('Resident Information')
                    ->schema([

                        TextEntry::make('resident.first_name')
                            ->label('First Name'),

                        TextEntry::make('resident.last_name')
                            ->label('Last Name'),

                    ])
                    ->columns(2),

                Section::make('Vaccination Details')
                    ->schema([

                        TextEntry::make('vaccine_category')
                            ->label('Vaccine Category')
                            ->placeholder('Not specified'),

                        TextEntry::make('vaccine_name')
                            ->label('Vaccine'),

                        TextEntry::make('dose')
                            ->label('Dose Number'),

                        TextEntry::make('vaccination_date')
                            ->label('Date Administered')
                            ->date(),

                        TextEntry::make('next_dose_date')
                            ->label('Next Dose Date')
                            ->date()
                            ->placeholder('Not scheduled'),

                        TextEntry::make('batch_number')
                            ->label('Batch / Lot Number')
                            ->placeholder('Not provided'),

                        TextEntry::make('status')
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                'Completed' => 'success',
                                'Pending' => 'warning',
                                'Missed' => 'danger',
                                default => 'gray',
                            }),

                    ])
                    ->columns(2),

                Section::make('Administration Information')
                    ->schema([

                        TextEntry::make('administered_by')
                            ->placeholder('Not specified'),

                        TextEntry::make('health_facility')
                            ->placeholder('Not specified'),

                        TextEntry::make('notes')
                            ->placeholder('No notes')
                            ->columnSpanFull(),

                    ])
                    ->columns(2),

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                Tables\Columns\TextColumn::make('resident.first_name')
                    ->label('First Name')
                    ->searchable(),

                Tables\Columns\TextColumn::make('resident.last_name')
                    ->label('Last Name')
                    ->searchable(),

                Tables\Columns\TextColumn::make('vaccine_category')
                    ->label('Category')
                    ->badge()
                    ->color('info')
                    ->searchable(),

                Tables\Columns\TextColumn::make('vaccine_name')
                    ->label('Vaccine')
                    ->searchable(),

                Tables\Columns\TextColumn::make('dose')
                    ->label('Dose'),

                Tables\Columns\TextColumn::make('vaccination_date')
                    ->label('Date Administered')
                    ->date()
                    ->sortable(),

                Tables\Columns\TextColumn::make('next_dose_date')
                    ->label('Next Dose')
                    ->date()
                    ->sortable()
                    ->placeholder('Not scheduled'),

                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Completed' => 'success',
                        'Pending' => 'warning',
                        'Missed' => 'danger',
                        default => 'gray',
                    }),

            ])

            ->filters([

                Tables\Filters\SelectFilter::make('vaccine_category')
                    ->label('Vaccine Category')
                    ->options(self::getCategoryOptions()),

                Tables\Filters\SelectFilter::make('vaccine_name')
                    ->label('Vaccine')
                    ->options(self::getVaccineOptions()),

                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'Completed' => 'Completed',
                        'Pending' => 'Pending',
                        'Missed' => 'Missed',
                    ]),

            ])

            ->actions([

                Tables\Actions\ViewAction::make()
                    ->modalHeading('Vaccination Details')
                    ->modalWidth('4xl'),

                Tables\Actions\EditAction::make(),

                Tables\Actions\DeleteAction::make()
                    ->requiresConfirmation(),

            ])

            ->bulkActions([])
            ->defaultSort('vaccination_date', 'desc')
            ->striped()
            ->paginated([10, 25, 50]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListVaccinations::route('/'),
            'create' => Pages\CreateVaccination::route('/create'),
            'edit' => Pages\EditVaccination::route('/{record}/edit'),
        ];
    }
}
