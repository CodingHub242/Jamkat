<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use App\Filament\Resources\ProductResource\RelationManagers;
use App\Models\Product;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\DatePicker;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

use Filament\Forms\Components\Image;
use Filament\Tables\Columns\ImageColumn;
use Filament\Forms\Components\FileUpload;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Products';

    protected static ?string $breadcrumb = "Products";

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('prod_name')
                ->label('Product Name')
                ->placeholder('Enter product name')
                ->required()
                ->maxLength(255),
                 Forms\Components\TextInput::make('serial')
                ->label('Product Serial Number/ID')
                ->placeholder('Enter product serial number')
                ->maxLength(255),
                Forms\Components\TextInput::make('shelf_location')
                ->label('Product Location - (optional)')
                ->placeholder('Enter product location')
                ->maxLength(255),
                
                DatePicker::make('expiry_date')
                ->label('Expiry Date')
                ->required()
                ->native(false),

                //  Forms\Components\DatePicker::make('expiry_date')
                // ->label('Expiry Date')
                // ->default('Jan 21,2000')
                // ->required()
                // ->native(false),
          
                FileUpload::make('images')
                    ->label('Product Image')
                    ->multiple() // Enable multiple file uploads
                    ->image() // Restrict to image files
                    ->directory('/storage/images') // Specify the upload directory
                    ->disk('public') // Use the public disk
                    ->imagePreviewHeight('100')
                    //->preview()
                    ->visibility('public')
                    ->maxFiles(5), // Limit the number of files

                Forms\Components\Select::make('status')
                ->default('Active')
                ->visible(fn ($livewire) => $livewire instanceof \Filament\Resources\Pages\EditRecord)
                ->options([
                    'Active'=> 'Active',
                    'Expired'=> 'Expired',
                ])
                
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
        ->emptyStateHeading('No Records Found') // Custom heading
        ->emptyStateDescription('Will populate and show records as data comes in.')
            ->columns([
                 Tables\Columns\TextColumn::make('prod_name')
                 ->label('Product Name')
                ->sortable(),

                Tables\Columns\TextColumn::make('serial')
                 ->label('Serial Number')
                ->sortable(),

                ImageColumn::make('images')
                ->label('Product Image')
                ->square()
               // ->directory('storage') // Optional: Set a custom label
                ->size(50), 

               Tables\Columns\TextColumn::make('expiry_date')
                    ->date()
                    ->sortable(),

                Tables\Columns\TextColumn::make('status')
                ->badge()
                ->color(fn(string $state): string => match ($state) {
                    'Expired' => 'warning',
                    'Active' => 'success',
                })
                ->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\ViewAction::make(),
                Tables\Actions\DeleteAction::make(),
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
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}
