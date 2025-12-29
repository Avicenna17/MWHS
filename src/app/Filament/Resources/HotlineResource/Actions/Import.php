<?php

namespace App\Filament\Resources\HotlineResource\Actions;

use App\Imports\HotlineImport;
use Filament\Actions\Action;
use Maatwebsite\Excel\Facades\Excel;
use Filament\Notifications\Notification;
use Filament\Forms\Components\FileUpload;

class Import
{
    public static function make(): Action
    {
        return Action::make('import')
            ->label('Import Excel')
            ->icon('heroicon-o-arrow-up-tray')
            ->color('info')
            ->form([
                FileUpload::make('file')
                    ->label('Pilih File Excel')
                    ->required()
                    ->acceptedFileTypes([
                        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                        'application/vnd.ms-excel',
                    ])
                    ->storeFiles(false),
            ])
            ->modalHeading('Import Data Hotline')
            ->modalSubmitActionLabel('Import Sekarang')
            ->action(function (array $data) {
                $file = $data['file'] ?? null;

                if (!$file) {
                    Notification::make()
                        ->title('Gagal Mengimpor')
                        ->body('Tidak ada file yang diupload.')
                        ->danger()
                        ->send();
                    return;
                }

                // Validasi tipe file upload
                $isLivewireTemp = class_exists('Livewire\\TemporaryUploadedFile') && is_a($file, 'Livewire\\TemporaryUploadedFile', true);
                $isIlluminateUpload = is_a($file, \Illuminate\Http\UploadedFile::class, true);
                if (!$isLivewireTemp && !$isIlluminateUpload) {
                    Notification::make()
                        ->title('Gagal Mengimpor')
                        ->body('Tipe file upload tidak dikenali.')
                        ->danger()
                        ->send();
                    return;
                }

                try {
                    $path = $file->getRealPath();

                    if (!$path || !file_exists($path)) {
                        Notification::make()
                            ->title('Gagal Mengimpor')
                            ->body('File tidak ditemukan di server. Coba upload ulang.')
                            ->danger()
                            ->send();
                        return;
                    }

                    // Jalankan import menggunakan Maatwebsite Excel
                    Excel::import(new HotlineImport, $path);

                    Notification::make()
                        ->title('Import Berhasil')
                        ->body('Data Hotline berhasil diimpor dari Excel.')
                        ->success()
                        ->send();
                } catch (\Throwable $e) {
                    Notification::make()
                        ->title('Gagal Mengimpor')
                        ->body('Terjadi kesalahan saat import: ' . $e->getMessage())
                        ->danger()
                        ->send();
                }
            });
    }
}
