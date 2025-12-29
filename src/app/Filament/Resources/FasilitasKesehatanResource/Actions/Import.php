<?php

namespace App\Filament\Resources\FasilitasKesehatanResource\Actions;

use App\Imports\FaskesImport;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Notifications\Notification;
use Maatwebsite\Excel\Facades\Excel;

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
                    // Jangan simpan otomatis ke storage
                    ->storeFiles(false),
            ])
            ->modalHeading('Import Data Fasilitas Kesehatan')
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

                // ✅ Deteksi tipe file upload (Livewire temp / UploadedFile)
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

                    Excel::import(new FaskesImport, $path);

                    Notification::make()
                        ->title('Import Berhasil')
                        ->body('Data Fasilitas Kesehatan berhasil diimport.')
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
