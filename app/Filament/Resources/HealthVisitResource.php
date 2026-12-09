<?php

namespace App\Filament\Resources;

use App\Filament\Resources\HealthVisitResource\Pages;
use App\Models\HealthVisit;
use App\Models\Resident;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;

class HealthVisitResource extends Resource
{
    protected static ?string $model = HealthVisit::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';

    protected static ?string $navigationGroup = 'Health Monitoring';

    protected static ?string $navigationLabel = 'Health Visits';

    protected static ?string $modelLabel = 'Health Visit';

    protected static ?string $pluralModelLabel = 'Health Visits';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Resident Information')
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

                Forms\Components\Section::make('Visit Details')
                    ->schema([
                        Forms\Components\DatePicker::make('visit_date')
                            ->required()
                            ->native(false),

                        Forms\Components\TextInput::make('visit_type')
                            ->required()
                            ->maxLength(255),

                        Forms\Components\Textarea::make('reason_for_visit')
                            ->label('Reason for Visit')
                            ->rows(2),

                        Forms\Components\Textarea::make('observations')
                            ->rows(3),

                        Forms\Components\Textarea::make('action_taken')
                            ->label('Action Taken')
                            ->rows(3),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Referral Information')
                    ->schema([
                        Forms\Components\Toggle::make('referred')
                            ->label('Resident Referred?')
                            ->default(false)
                            ->live(),

                        Forms\Components\TextInput::make('referral_facility')
                            ->label('Referral Facility')
                            ->visible(fn (Forms\Get $get): bool =>
                                (bool) $get('referred')
                            )
                            ->required(fn (Forms\Get $get): bool =>
                                (bool) $get('referred')
                            )
                            ->maxLength(255),
                    ]),

                Forms\Components\Section::make('Additional Information')
                    ->schema([
                        Forms\Components\Textarea::make('notes')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),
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

                Section::make('Visit Details')
                    ->schema([
                        TextEntry::make('visit_date')
                            ->date(),

                        TextEntry::make('visit_type'),

                        TextEntry::make('reason_for_visit')
                            ->placeholder('Not provided'),

                        TextEntry::make('observations')
                            ->placeholder('No observations recorded'),

                        TextEntry::make('action_taken')
                            ->placeholder('No action recorded'),

                        TextEntry::make('referred')
                            ->badge()
                            ->formatStateUsing(fn ($state) =>
                                $state ? 'Yes' : 'No'
                            )
                            ->color(fn ($state) =>
                                $state ? 'warning' : 'success'
                            ),

                        TextEntry::make('referral_facility')
                            ->placeholder('Not applicable'),

                        TextEntry::make('notes')
                            ->placeholder('No additional notes'),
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
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('resident.last_name')
                    ->label('Last Name')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('visit_date')
                    ->date()
                    ->sortable(),

                Tables\Columns\TextColumn::make('visit_type')
                    ->searchable(),

                Tables\Columns\IconColumn::make('referred')
                    ->label('Referred')
                    ->boolean(),

                Tables\Columns\TextColumn::make('referral_facility')
                    ->label('Referral Facility')
                    ->placeholder('—')
                    ->toggleable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('visit_type')
                    ->options(
                        fn (): array => HealthVisit::query()
                            ->whereNotNull('visit_type')
                            ->distinct()
                            ->orderBy('visit_type')
                            ->pluck('visit_type', 'visit_type')
                            ->all()
                    ),

                Tables\Filters\TernaryFilter::make('referred')
                    ->label('Referral Status'),
            ])
            ->actions([
    Tables\Actions\ViewAction::make()
        ->modalHeading('Health Visit Details')
        ->modalWidth('4xl'),

    Tables\Actions\EditAction::make(),

    Tables\Actions\DeleteAction::make()
        ->requiresConfirmation(),
])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([]),
            ])
            ->defaultSort('visit_date', 'desc');
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
{
    return [
        'index' => Pages\ListHealthVisits::route('/'),
        'create' => Pages\CreateHealthVisit::route('/create'),
        'edit' => Pages\EditHealthVisit::route('/{record}/edit'),
    ];
}
}
