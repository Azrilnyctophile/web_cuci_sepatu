<?php

namespace App\Filament\Resources;

use App\Models\Order;
use Filament\Forms;
use Filament\Tables;
use Filament\Resources\Resource;
use Filament\Forms\Form;
use Filament\Tables\Table;
use App\Filament\Resources\OrderResource\Pages;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;
    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document';
    protected static ?string $navigationLabel = 'Pemesanan';
    protected static ?string $navigationGroup = 'Manajemen';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('nama_lengkap')->label('Nama Lengkap')->required(),
                Forms\Components\TextInput::make('nomor_whatsapp')->label('No. WhatsApp')->required(),
                Forms\Components\TextInput::make('jenis_sepatu')->label('Jenis Sepatu')->required(),
                Forms\Components\Select::make('paket_layanan')
                    ->options([
                        'fast cleaning' => 'Fast Cleaning',
                        'deep cleaning' => 'Deep Cleaning',
                        'white shoes' => 'white shoes',
                        'suede treatment' => 'Suede Treatment',
                        'unyellowing' => 'Unyellowing',
                    ])
                    ->label('Paket Layanan')
                    ->required(),
                Forms\Components\Textarea::make('catatan_tambahan')->label('Catatan Tambahan'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nama_lengkap')->searchable(),
                Tables\Columns\TextColumn::make('nomor_whatsapp'),
                Tables\Columns\TextColumn::make('jenis_sepatu'),
                Tables\Columns\TextColumn::make('paket_layanan'),
                Tables\Columns\TextColumn::make('catatan_tambahan')->limit(30)->wrap(),
                Tables\Columns\TextColumn::make('created_at')->label('Dibuat')->dateTime('d-m-Y H:i'),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOrders::route('/'),
            'create' => Pages\CreateOrder::route('/create'),
            'edit' => Pages\EditOrder::route('/{record}/edit'),
        ];
    }
}
