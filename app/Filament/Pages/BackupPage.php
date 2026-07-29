<?php

namespace App\Filament\Pages;

use ZipArchive;
use RecursiveIteratorIterator;
use RecursiveDirectoryIterator;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Pages\Page;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\{Collection, Number, Str};
use Illuminate\Support\Facades\Storage;
use Spatie\DbDumper\Databases\MariaDb;

class BackupPage extends Page implements HasTable
{
    use InteractsWithTable;

    protected static ?int $navigationSort = 8;
    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedArchiveBox;
    protected static string |\UnitEnum | null $navigationGroup = 'System and Settings';
    protected static ?string $title = 'Backup';
    protected string $view = 'filament.pages.backup-page';

    protected function getHeaderActions(): array
    {
        return [
            Action::make('backup')
                ->label('Jalankan Backup')
                ->icon('heroicon-o-arrow-down-tray')
                ->action(fn() => $this->runBackupProcess())
                ->requiresConfirmation()
                ->modalHeading('Mulai Proses Backup?')
                ->modalDescription('Proses ini akan memakan waktu bergantung pada besarnya ukuran database dan folder public Anda.'),
        ];
    }

    public function runBackupProcess()
    {
        try {
            $timestamp = now()->format('Y_m_d_H_i_s');
            $sqlFileName = "dump_{$timestamp}.sql";
            $zipFileName = "backup_{$timestamp}.zip";

            $appStoragePath = storage_path('app');
            $sqlFilePath = $appStoragePath . '/' . $sqlFileName;
            $zipFilePath = $appStoragePath . '/' . $zipFileName;
            $publicFolderPath = storage_path('app/public');

            $privateFolderPath = storage_path('app/private');
            $privateZipFilePath = $privateFolderPath . '/' . $zipFileName;

            MariaDb::create()
                ->setDbName(env('DB_DATABASE'))
                ->setUserName(env('DB_USERNAME'))
                ->setPassword(env('DB_PASSWORD'))
                ->dumpToFile($sqlFilePath);

            $zip = new ZipArchive();
            if ($zip->open($zipFilePath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === true) {
                $zip->addFile($sqlFilePath, $sqlFileName);

                if (is_dir($publicFolderPath)) {
                    $files = new RecursiveIteratorIterator(
                        new RecursiveDirectoryIterator($publicFolderPath),
                        RecursiveIteratorIterator::LEAVES_ONLY
                    );

                    foreach ($files as $name => $file) {
                        if (!$file->isDir()) {
                            $filePath = $file->getRealPath();
                            $relativePath = 'public/' . substr($filePath, strlen($publicFolderPath) + 1);
                            $zip->addFile($filePath, $relativePath);
                        }
                    }
                }

                $zip->close();
            }

            if (file_exists($sqlFilePath)) {
                unlink($sqlFilePath);
            }
            if (!is_dir($privateFolderPath)) {
                mkdir($privateFolderPath, 0755, true);
            }
            if (file_exists($zipFilePath)) {
                rename($zipFilePath, $privateZipFilePath);
            }

            Notification::make()
                ->title('Backup Berhasil Dibuat')
                ->success()
                ->send();
        } catch (\Exception $e) {
            Notification::make()
                ->title('Backup Gagal')
                ->body($e->getMessage())
                ->danger()
                ->send();
        }
    }

    public function getTableRecordKey($record): string
    {
        return $record['id'];
    }

    public function getBackups(): Collection
    {
        $files = Storage::disk('local')->files('/');
        $backups = [];

        foreach ($files as $file) {
            $filename = basename($file);
            if (Str::startsWith($filename, 'backup_') && Str::endsWith($filename, '.zip')) {
                $backups[] = [
                    'key'       => $filename,
                    'id'        => md5($filename),
                    'name'      => $filename,
                    'size'      => Number::fileSize(Storage::disk('local')->size($file)),
                    'date'      => now()
                        ->setTimestamp(Storage::disk('local')->lastModified($file))
                        ->format('d M Y, H:i:s'),
                    'timestamp' => Storage::disk('local')->lastModified($file),
                ];
            }
        }

        return collect($backups)->sortByDesc('timestamp')->values();
    }

    public function table(Table $table): Table
    {
        return $table
            ->heading('Daftar Backup')
            ->description('Backup database dan folder public.')
            ->records(fn() => $this->getBackups())
            ->columns([
                TextColumn::make('index')
                    ->label('No.')
                    ->rowIndex(),
                TextColumn::make('date')
                    ->label('Tanggal')
                    ->sortable(),
                TextColumn::make('name')
                    ->label('Nama File')
                    ->copyable()
                    ->copyMessage('Nama file disalin')
                    ->copyMessageDuration(1500),
                TextColumn::make('size')
                    ->label('Ukuran')
                    ->alignEnd(),
            ])
            ->recordActions([
                ActionGroup::make([
                    Action::make('download')
                        ->label('Download')
                        ->icon('heroicon-m-arrow-down-tray')
                        ->action(fn(array $record) => $this->downloadBackup($record['name'])),
                    Action::make('delete')
                        ->label('Hapus')
                        ->color('danger')
                        ->icon('heroicon-m-trash')
                        ->requiresConfirmation()
                        ->modalHeading('Hapus File Backup?')
                        ->modalDescription('Apakah Anda yakin ingin menghapus file backup ini?')
                        ->action(fn(array $record) => $this->deleteBackup($record['name'])),
                ])
                    ->tooltip('Aksi'),
            ])
            ->emptyStateIcon('heroicon-o-archive-box')
            ->emptyStateHeading('Belum ada backup')
            ->emptyStateDescription('Jalankan proses backup untuk membuat file backup pertama.')
            ->emptyStateActions([
                Action::make('create')
                    ->label('Jalankan Backup')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->action(fn() => $this->runBackupProcess())
                    ->requiresConfirmation()
                    ->modalHeading('Mulai Proses Backup?')
                    ->modalDescription('Proses ini akan memakan waktu bergantung pada besarnya ukuran database dan folder public Anda.'),
            ]);
    }

    public function downloadBackup(string $filename)
    {
        return Storage::disk('local')->download($filename);
    }

    public function deleteBackup(string $filename)
    {
        Storage::disk('local')->delete($filename);

        Notification::make()
            ->title('File backup dihapus')
            ->success()
            ->send();
    }
}
