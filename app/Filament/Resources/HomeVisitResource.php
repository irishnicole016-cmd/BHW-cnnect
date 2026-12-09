<?php

namespace App\Filament\Resources;

use App\Filament\Resources\HomeVisitResource\Pages;
use App\Models\HomeVisit;
use App\Models\Resident;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;

class HomeVisitResource extends Resource
{
    protected static ?string $model = HomeVisit::class;

    protected static ?string $navigationIcon = 'heroicon-o-home';

    protected static ?string $navigationGroup = 'Health Monitoring';

    protected static ?string $navigationLabel = 'Home Visits';

    public static function form(Form $form): Form
    {
        return $form->schema([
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
                        ->required(),

                    Forms\Components\TimePicker::make('visit_time'),

                    Forms\Components\TextInput::make('visit_purpose')
                        ->required()
                        ->maxLength(255),

                    Forms\Components\Select::make('status')
                        ->options([
                            'Scheduled' => 'Scheduled',
                            'Completed' => 'Completed',
                            'Cancelled' => 'Cancelled',
                        ])
                        ->required(),
                ])
                ->columns(2),

            Forms\Components\Section::make('Visit Notes')
                ->schema([
                    Forms\Components\Textarea::make('observations'),

                    Forms\Components\Textarea::make('assistance_provided'),

                    Forms\Components\Textarea::make('remarks'),
                ])
                ->columns(2),
        ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist->schema([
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
                    TextEntry::make('visit_date')->date(),

                    TextEntry::make('visit_time')
                        ->placeholder('Not specified'),

                    TextEntry::make('visit_purpose'),

                    TextEntry::make('status')->badge(),
                ])
                ->columns(2),

            Section::make('Visit Notes')
                ->schema([
                    TextEntry::make('observations')
                        ->placeholder('No observations'),

                    TextEntry::make('assistance_provided')
                        ->placeholder('No assistance recorded'),

                    TextEntry::make('remarks')
                        ->placeholder('No remarks'),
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

                Tables\Columns\TextColumn::make('visit_date')
                    ->date()
                    ->sortable(),

                Tables\Columns\TextColumn::make('visit_time'),

                Tables\Columns\TextColumn::make('visit_purpose')
                    ->searchable(),

                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Scheduled' => 'info',
                        'Completed' => 'success',
                        'Cancelled' => 'danger',
                        default => 'gray',
                    }),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'Scheduled' => 'Scheduled',
                        'Completed' => 'Completed',
                        'Cancelled' => 'Cancelled',
                    ]),
            ])
            ->actions([
                Tables\Actions\ViewAction::make()
                    ->modalHeading('Home Visit Details')
                    ->modalWidth('4xl'),

                Tables\Actions\EditAction::make(),

                Tables\Actions\DeleteAction::make()
                    ->requiresConfirmation(),
            ])
            ->bulkActions([]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListHomeVisits::route('/'),
            'create' => Pages\CreateHomeVisit::route('/create'),
            'edit' => Pages\EditHomeVisit::route('/{record}/edit'),
        ];
    }
}
