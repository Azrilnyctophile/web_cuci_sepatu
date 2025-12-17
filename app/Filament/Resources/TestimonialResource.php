<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TestimonialResource\Pages;
use App\Models\Testimonial;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TestimonialResource extends Resource
{
    protected static ?string $model = Testimonial::class;

    protected static ?string $navigationIcon = 'heroicon-o-chat-bubble-left-ellipsis';
    protected static ?string $navigationLabel = 'Testimonials';
    protected static ?string $navigationGroup = 'Landing Page';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('nama')
                    ->required()
                    ->maxLength(100),

                Forms\Components\Textarea::make('pesan')
                    ->required(),

                Forms\Components\Select::make('rating')
                    ->options([
                        1 => '⭐',
                        2 => '⭐⭐',
                        3 => '⭐⭐⭐',
                        4 => '⭐⭐⭐⭐',
                        5 => '⭐⭐⭐⭐⭐',
                    ])
                    ->required(),

                Forms\Components\Select::make('foto')
                    ->label('Foto Profil')
                    ->options([
                        'https://randomuser.me/api/portraits/men/1.jpg' => 'Pria 1',
                        'https://randomuser.me/api/portraits/women/2.jpg' => 'Wanita 2',
                        'https://randomuser.me/api/portraits/men/3.jpg' => 'Pria 3',
                        'https://randomuser.me/api/portraits/women/4.jpg' => 'Wanita 4',
                    ])
                    ->required()
                    ->searchable(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nama')->searchable(),
                Tables\Columns\TextColumn::make('pesan')->limit(50),
                Tables\Columns\TextColumn::make('rating'),
                Tables\Columns\ImageColumn::make('foto')
                    ->circular()
                    ->label('Foto'),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTestimonials::route('/'),
            'create' => Pages\CreateTestimonial::route('/create'),
            'edit' => Pages\EditTestimonial::route('/{record}/edit'),
        ];
    }
}
