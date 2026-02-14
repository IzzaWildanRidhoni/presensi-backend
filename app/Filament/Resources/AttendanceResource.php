<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AttendanceResource\Pages;
use App\Models\Attendance;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class AttendanceResource extends Resource
{
    protected static ?string $model = Attendance::class;
    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-check';
    protected static ?string $navigationLabel = 'Presensi';
    protected static ?string $modelLabel = 'Presensi';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Data Presensi')
                    ->schema([
                        Forms\Components\Select::make('employee_id')
                            ->label('Karyawan')
                            ->relationship('employee', 'name')
                            ->searchable()
                            ->required(),
                        Forms\Components\DatePicker::make('date')
                            ->label('Tanggal')
                            ->required()
                            ->default(now()),
                        Forms\Components\Select::make('status')
                            ->label('Status')
                            ->options([
                                'hadir' => 'Hadir',
                                'telat' => 'Telat',
                                'izin' => 'Izin',
                                'sakit' => 'Sakit',
                                'alpha' => 'Alpha',
                            ])
                            ->required()
                            ->default('hadir'),
                    ])->columns(3),

                Forms\Components\Section::make('Waktu Absen')
                    ->schema([
                        Forms\Components\TimePicker::make('check_in')
                            ->label('Jam Masuk'),
                        Forms\Components\TimePicker::make('check_out')
                            ->label('Jam Pulang'),
                    ])->columns(2),

                Forms\Components\Section::make('Lokasi Check In')
                    ->schema([
                        Forms\Components\TextInput::make('check_in_latitude')
                            ->label('Latitude')
                            ->numeric(),
                        Forms\Components\TextInput::make('check_in_longitude')
                            ->label('Longitude')
                            ->numeric(),
                        Forms\Components\FileUpload::make('check_in_photo')
                            ->label('Foto Masuk')
                            ->image()
                            ->directory('attendance-photos'),
                    ])->columns(3),

                Forms\Components\Section::make('Lokasi Check Out')
                    ->schema([
                        Forms\Components\TextInput::make('check_out_latitude')
                            ->label('Latitude')
                            ->numeric(),
                        Forms\Components\TextInput::make('check_out_longitude')
                            ->label('Longitude')
                            ->numeric(),
                        Forms\Components\FileUpload::make('check_out_photo')
                            ->label('Foto Pulang')
                            ->image()
                            ->directory('attendance-photos'),
                    ])->columns(3),

                Forms\Components\Textarea::make('notes')
                    ->label('Catatan')
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('date')
                    ->label('Tanggal')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('employee.name')
                    ->label('Karyawan')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('employee.nip')
                    ->label('NIP')
                    ->searchable(),
                Tables\Columns\TextColumn::make('check_in')
                    ->label('Jam Masuk')
                    ->time(),
                Tables\Columns\TextColumn::make('check_out')
                    ->label('Jam Pulang')
                    ->time(),
                Tables\Columns\BadgeColumn::make('status')
                    ->label('Status')
                    ->colors([
                        'success' => 'hadir',
                        'warning' => 'telat',
                        'primary' => 'izin',
                        'info' => 'sakit',
                        'danger' => 'alpha',
                    ]),
                Tables\Columns\ImageColumn::make('check_in_photo')
                    ->label('Foto Masuk')
                    ->circular(),
            ])
            ->defaultSort('date', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('employee_id')
                    ->label('Karyawan')
                    ->relationship('employee', 'name')
                    ->searchable(),
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'hadir' => 'Hadir',
                        'telat' => 'Telat',
                        'izin' => 'Izin',
                        'sakit' => 'Sakit',
                        'alpha' => 'Alpha',
                    ]),
                Tables\Filters\Filter::make('date')
                    ->form([
                        Forms\Components\DatePicker::make('from')
                            ->label('Dari Tanggal'),
                        Forms\Components\DatePicker::make('until')
                            ->label('Sampai Tanggal'),
                    ])
                    ->query(function ($query, array $data) {
                        return $query
                            ->when($data['from'], fn($q) => $q->whereDate('date', '>=', $data['from']))
                            ->when($data['until'], fn($q) => $q->whereDate('date', '<=', $data['until']));
                    }),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAttendances::route('/'),
            'create' => Pages\CreateAttendance::route('/create'),
            'edit' => Pages\EditAttendance::route('/{record}/edit'),
        ];
    }
}
