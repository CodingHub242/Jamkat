<?php

namespace App\Filament\Resources;

use App\Filament\Resources\StaffResource\Pages;
use App\Filament\Resources\StaffResource\RelationManagers;
use App\Models\Staff;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

use Filament\Forms\Components\Image;
use Filament\Tables\Columns\ImageColumn;
use Filament\Forms\Components\FileUpload;

class StaffResource extends Resource
{
    protected static ?string $model = Staff::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Staff';

    protected static ?string $breadcrumb = "Staff";

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                ->label('Staff Name')
                ->placeholder('enter name')
                ->required()
                ->maxLength(255),
                Forms\Components\TextInput::make('email')
                ->label("Staff's Email")
                ->placeholder('enter email')
                ->required()
                ->maxLength(255),
                Forms\Components\TextInput::make('phone')
                ->label('Phone Number')
                ->numeric()
                ->placeholder('02xxxxxxx')
                ->maxLength(15),

                Forms\Components\Select::make('role_position')
                ->default('Staff')
                ->options([
                    'Staff'=> 'Staff',
                ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
         ->emptyStateHeading('No Records Found') // Custom heading
        ->emptyStateDescription('Will populate and show records as data comes in.')
            ->columns([
                Tables\Columns\TextColumn::make('name')
                 ->label('Product Name')
                ->sortable(),

                Tables\Columns\TextColumn::make('role_position')
                 ->label('Job Position')
                ->sortable(),

                
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\ViewAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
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
            'index' => Pages\ListStaff::route('/'),
            'create' => Pages\CreateStaff::route('/create'),
            'edit' => Pages\EditStaff::route('/{record}/edit'),
        ];
    }
}
