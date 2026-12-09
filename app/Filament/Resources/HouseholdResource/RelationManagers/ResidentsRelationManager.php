<?php

namespace App\Filament\Resources\HouseholdResource\RelationManagers;

use App\Models\Resident;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class ResidentsRelationManager extends RelationManager
{
    protected static string $relationship = 'residents';

    protected static ?string $title = 'Household Members';

    protected static ?string $recordTitleAttribute = 'first_name';

    public function form(Form $form): Form
    {
        return $form
            ->schema([

                Forms\Components\Section::make('Personal Information')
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

                Forms\Components\Section::make('Contact Information')
                    ->schema([

                        Forms\Components\TextInput::make('contact_number')
                            ->tel()
                            ->maxLength(20),

                        Forms\Components\TextInput::make('address')
                            ->maxLength(255),

                        Forms\Components\TextInput::make('emergency_contact')
                            ->maxLength(255),

                    ])
                    ->columns(2),

                Forms\Components\Section::make('Additional Information')
                    ->schema([

                        Forms\Components\Textarea::make('notes')
                            ->rows(3)
                            ->columnSpanFull(),

                    ]),

            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('first_name')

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
                    ->label('Birth Date')
                    ->date(),

                Tables\Columns\TextColumn::make('sex')
                    ->badge()
                    ->color(fn (string $state): string =>
                        $state === 'Male' ? 'info' : 'success'
                    ),

                Tables\Columns\TextColumn::make('contact_number')
                    ->label('Contact Number')
                    ->placeholder('Not provided'),

                Tables\Columns\TextColumn::make('civil_status')
                    ->label('Civil Status')
                    ->placeholder('Not provided'),

            ])

            ->headerActions([

                // Add a new resident directly to this household.
                Tables\Actions\CreateAction::make()
                    ->label('Add Resident')
                    ->icon('heroicon-o-user-plus')
                    ->modalHeading('Add Household Resident')
                    ->modalWidth('4xl'),

                // Assign an existing resident without a household.
                Tables\Actions\Action::make('assignExisting')
                    ->label('Assign Existing Resident')
                    ->icon('heroicon-o-link')
                    ->color('success')

                    ->form([

                        Forms\Components\Select::make('resident_id')
                            ->label('Select Resident')
                            ->options(fn () => Resident::query()
                                ->whereNull('household_id')
                                ->orderBy('last_name')
                                ->get()
                                ->mapWithKeys(fn (Resident $resident) => [
                                    $resident->id => $resident->first_name
                                        . ' '
                                        . $resident->last_name,
                                ])
                                ->all()
                            )
                            ->searchable()
                            ->required(),

                    ])

                    ->action(function (array $data): void {

                        $resident = Resident::query()
                            ->whereKey($data['resident_id'])
                            ->whereNull('household_id')
                            ->firstOrFail();

                        $resident->household()->associate(
                            $this->getOwnerRecord()
                        );

                        $resident->save();

                    })

                    ->successNotificationTitle(
                        'Resident successfully assigned to household.'
                    )

                    ->visible(fn (): bool =>
                        Resident::query()
                            ->whereNull('household_id')
                            ->exists()
                    ),

            ])

            ->actions([

                Tables\Actions\ViewAction::make()
                    ->modalHeading('Resident Details'),

                Tables\Actions\EditAction::make()
                    ->modalHeading('Edit Resident')
                    ->modalWidth('4xl'),

            ])

            ->bulkActions([])

            ->defaultSort('last_name')
            ->striped()
            ->paginated([10, 25, 50]);
    }
}
