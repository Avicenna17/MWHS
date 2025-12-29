<?php

namespace App\Filament\Resources;

use Carbon\Carbon;
use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;

use App\Models\Lokasi;
use App\Models\Pemilik;
use App\Models\UnitFasilitas;
use App\Models\TenagaKesehatanJiwa;

use App\Filament\Resources\TenagaKesehatanJiwaResource\Pages;
use Filament\Tables\Columns\TextColumn;

class TenagaKesehatanJiwaResource extends Resource
{
    protected static ?string $model = TenagaKesehatanJiwa::class;
    protected static ?string $navigationGroup = 'Data SDMK';
    protected static ?string $navigationIcon = 'heroicon-o-user-group';
    protected static ?string $label = 'Tenaga Kesehatan Jiwa';
    protected static ?string $pluralLabel = 'Tenaga Kesehatan Jiwa';

    public static function form(Form $form): Form
    {
        // Helper: options lokasi dengan key = NAMA (bukan ID)
        $lokasiOptions = fn () => Lokasi::query()
            ->orderBy('tipe')
            ->orderBy('nama')
            ->get()
            ->mapWithKeys(function ($lokasi) {
                $prefix = ((int) $lokasi->tipe === 1) ? 'KAB. ' : 'KOTA ';
                // KEY = nama (sesuai kolom string), VALUE = label tampilan
                return [$lokasi->nama => $prefix . $lokasi->nama];
            })
            ->toArray();

        return $form->schema([
            Forms\Components\TextInput::make('bio_id')->label('Bio ID'),

            Forms\Components\TextInput::make('nama_lengkap')
                ->required()
                ->maxLength(255),

            Forms\Components\TextInput::make('kode_prov')
                ->default('35')
                ->disabled(), // lebih aman daripada readOnly

            Forms\Components\TextInput::make('nama_prov')
                ->default('JAWA TIMUR')
                ->disabled(),

            Forms\Components\TextInput::make('kode_kab')->label('Kode Kab/Kota'),

            // ✅ FIX: simpan NAMA, bukan ID
            Forms\Components\Select::make('nama_kab')
                ->label('Nama Kab/Kota')
                ->options($lokasiOptions)
                ->searchable()
                ->preload(),

            Forms\Components\TextInput::make('kode_kec')->label('Kode Kecamatan'),
            Forms\Components\TextInput::make('nama_kec')->label('Nama Kecamatan'),
            Forms\Components\TextInput::make('kode_desa')->label('Kode Desa/Kel'),
            Forms\Components\TextInput::make('nama_desa')->label('Nama Desa/Kel'),

            Forms\Components\TextInput::make('id_fasyankes')->label('ID Fasyankes'),
            Forms\Components\TextInput::make('kode_fasyankes')->label('Kode Fasyankes'),
            Forms\Components\TextInput::make('kode_fasyankes_baru')->label('Kode Fasyankes Baru'),
            Forms\Components\TextInput::make('nama_fasyankes')->label('Nama Fasyankes'),

            Forms\Components\Select::make('tipe_fasyankes')
                ->label('Tipe Fasyankes')
                ->options(fn () => UnitFasilitas::query()->orderBy('nama')->pluck('nama', 'nama')->toArray())
                ->required()
                ->searchable()
                ->preload(),

            Forms\Components\Select::make('tingkatan_fasyankes')
                ->options([
                    'Kab/Kota' => 'Kab/Kota',
                    'Kelas A' => 'Kelas A',
                    'Kelas B' => 'Kelas B',
                    'Kelas C' => 'Kelas C',
                    'Kelas D' => 'Kelas D',
                    'Non Rawat Inap' => 'Non Rawat Inap',
                    'Rawat Inap' => 'Rawat Inap',
                ])
                ->label('Tingkatan Fasyankes')
                ->searchable()
                ->preload(),

            Forms\Components\Select::make('jenis_fasyankes')
                ->options([
                    'Apotik' => 'Apotik',
                    'Bidan' => 'Bidan',
                    'Dokter' => 'Dokter',
                    'Dokter Spesialis' => 'Dokter Spesialis',
                    'Pratama' => 'Pratama',
                    'Psikologi Klinis' => 'Psikologi Klinis',
                    'Puskesmas Pedesaan' => 'Puskesmas Pedesaan',
                    'Puskesmas Perkotaan' => 'Puskesmas Perkotaan',
                    'Puskesmas Sangat Terpencil' => 'Puskesmas Sangat Terpencil',
                    'RS Jiwa/RSKO' => 'RS Jiwa/RSKO',
                    'RS Umum' => 'RS Umum',
                    'RSIA' => 'RSIA',
                    'RSTP' => 'RSTP',
                    'Utama' => 'Utama',
                ])
                ->label('Jenis Fasyankes')
                ->searchable()
                ->preload(),

            Forms\Components\Select::make('pemilik_fasyankes_id')
                ->label('Pemilik Fasyankes')
                ->options(fn () => Pemilik::query()->orderBy('nama')->pluck('nama', 'id')->toArray())
                ->searchable()
                ->preload(),

            Forms\Components\Select::make('status_aktif_fasyankes_teks')
                ->label('Status Aktif Fasyankes')
                ->options([
                    'Aktif' => 'Aktif',
                    'Tidak Aktif' => 'Tidak Aktif',
                ])
                ->default('Aktif')
                ->required(),

            Forms\Components\TextInput::make('id_kategori_sdmk')
                ->default('1')
                ->disabled(),

            Forms\Components\TextInput::make('kategori_sdmk')
                ->default('Tenaga Kesehatan')
                ->disabled(),

            Forms\Components\Select::make('id_rumpun_sdmk')
                ->options(['101' => '101', '102' => '102', '103' => '103'])
                ->label('ID Rumpun SDMK'),

            Forms\Components\Select::make('rumpun_sdmk')
                ->options([
                    'Keperawatan' => 'Keperawatan',
                    'Medis' => 'Medis',
                    'Psikologi Klinis' => 'Psikologi Klinis',
                ])
                ->searchable()
                ->preload(),

            Forms\Components\Select::make('grup_sdmk')
                ->options([
                    'Dokter Spesialis dan Sub Spesialis' => 'Dokter Spesialis dan Sub Spesialis',
                    'Perawat' => 'Perawat',
                    'Nakes Lainnya' => 'Nakes Lainnya',
                ])
                ->label('Grup SDMK')
                ->searchable()
                ->preload(),

            Forms\Components\TextInput::make('id_jenis')->label('ID Jenis'),

            Forms\Components\Select::make('nama_jenis')
                ->options([
                    'Dokter Spesialis' => 'Dokter Spesialis',
                    'Perawat Kesehatan Jiwa' => 'Perawat Kesehatan Jiwa',
                    'Psikologi Klinis' => 'Psikologi Klinis',
                ])
                ->label('Nama Jenis')
                ->searchable()
                ->preload(),

            Forms\Components\TextInput::make('id_sdmk')->label('ID SDMK'),

            Forms\Components\Select::make('nomenklatur')
                ->options([
                    'Dokter Spesialis Psikiatri-Kedokteran Jiwa (Sp.KJ)' => 'Dokter Spesialis Psikiatri-Kedokteran Jiwa (Sp.KJ)',
                    'Perawat Kesehatan Jiwa' => 'Perawat Kesehatan Jiwa',
                    'Psikologi Klinis' => 'Psikologi Klinis',
                    'Sub Spesialis Kesehatan Jiwa Anak dan Remaja' => 'Sub Spesialis Kesehatan Jiwa Anak dan Remaja',
                ])
                ->searchable()
                ->preload(),

            Forms\Components\Select::make('grup_status')
                ->options([
                    'ASN' => 'ASN',
                    'Kontrak' => 'Kontrak',
                    'Lainnya' => 'Lainnya',
                    'Militer' => 'Militer',
                    'Penugasan Khusus' => 'Penugasan Khusus',
                    'PTT' => 'PTT',
                    'Tenaga Ahli' => 'Tenaga Ahli',
                    'Tetap (Non ASN)' => 'Tetap (Non ASN)',
                    'Tidak Tetap (Non ASN)' => 'Tidak Tetap (Non ASN)',
                ])
                ->searchable()
                ->preload(),

            Forms\Components\Select::make('status_kepeg')
                ->options([
                    'Kontrak BLU/BLUD' => 'Kontrak BLU/BLUD',
                    'Kontrak Daerah' => 'Kontrak Daerah',
                    'Mitra/Mitra JKN' => 'Mitra/Mitra JKN',
                    'Pendayagunaan Dokter Spesialis' => 'Pendayagunaan Dokter Spesialis',
                    'PNS' => 'PNS',
                    'PPPK' => 'PPPK',
                    'PTT Daerah' => 'PTT Daerah',
                    'Sukarela' => 'Sukarela',
                    'Swasta (Tetap)' => 'Swasta (Tetap)',
                    'Swasta (Tidak Tetap)' => 'Swasta (Tidak Tetap)',
                    'Tenaga Ahli Dalam Negeri' => 'Tenaga Ahli Dalam Negeri',
                    'Tenaga Lain yang Belum Tercantum' => 'Tenaga Lain yang Belum Tercantum',
                    'TNI AD' => 'TNI AD',
                    'TNI AL' => 'TNI AL',
                ])
                ->searchable()
                ->preload(),

            Forms\Components\Select::make('jenis_kelamin')
                ->options(['Laki-Laki' => 'Laki-Laki', 'Perempuan' => 'Perempuan'])
                ->required(),

            // ✅ FIX: simpan NAMA, bukan ID
            Forms\Components\Select::make('domisili_individu')
                ->label('Domisili Individu')
                ->options($lokasiOptions)
                ->searchable()
                ->preload(),

            Forms\Components\Select::make('status_str')
                ->options(['Seumur Hidup' => 'Seumur Hidup', 'Definitif' => 'Definitif'])
                ->label('Status STR')
                ->searchable()
                ->preload(),

            Forms\Components\Select::make('status_sip')
                ->label('Status SIP')
                ->options([
                    'Aktif' => 'Aktif',
                    'Tidak Aktif' => 'Tidak Aktif',
                ])
                ->default('Aktif')
                ->required(),

            Forms\Components\Textarea::make('alamat')->rows(2),

            Forms\Components\Toggle::make('status_verifikasi')
                ->label('Terverifikasi')
                ->onColor('warning')
                ->offColor('gray')
                ->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('status_verifikasi')
                    ->label('Status Verifikasi')
                    ->formatStateUsing(fn ($state) => $state ? 'Terverifikasi' : 'Belum Terverifikasi')
                    ->badge()
                    ->colors([
                        'success' => fn ($state) => $state === true,
                        'danger'  => fn ($state) => $state === false,
                    ]),

                Tables\Columns\TextColumn::make('nama_lengkap')->sortable()->searchable(),
                Tables\Columns\TextColumn::make('nama_fasyankes')->sortable()->searchable(),
                Tables\Columns\TextColumn::make('tipe_fasyankes')->badge()->color('info'),
                Tables\Columns\TextColumn::make('nomenklatur')->sortable()->searchable(),

                // Kalau sekarang sudah disimpan nama, tampilannya jadi benar
                Tables\Columns\TextColumn::make('domisili_individu')->sortable()->searchable(),

                Tables\Columns\TextColumn::make('status_str'),
                Tables\Columns\TextColumn::make('status_sip')
                    ->label('Status SIP')
                    ->badge()
                    ->colors([
                        'primary' => fn ($state) => $state === 'Aktif',
                        'danger'  => fn ($state) => $state === 'Tidak Aktif',
                    ]),

                Tables\Columns\TextColumn::make('alamat')->limit(40),

                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Terakhir Update')
                    ->formatStateUsing(fn ($state) => $state ? Carbon::parse($state)->format('d/m/Y H.i') : '-')
                    ->sortable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make()->slideOver(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageTenagaKesehatanJiwas::route('/'),
        ];
    }
}
