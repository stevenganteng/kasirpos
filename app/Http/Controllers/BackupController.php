<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\DB;

class BackupController extends Controller
{
    /**
     * Halaman menu backup database (khusus superadmin).
     */
    public function index()
    {
        return view('backup.index');
    }

    /**
     * Export seluruh database dalam bentuk file .sql
     */
    public function download()
    {
        $connection = config('database.default');

        if ($connection !== 'mysql') {
            return redirect()->route('backup.index')
                ->with('error', 'Backup otomatis saat ini hanya mendukung database MySQL.');
        }

        $database = config('database.connections.mysql.database');

        if (!$database) {
            return redirect()->route('backup.index')
                ->with('error', 'Konfigurasi database tidak ditemukan.');
        }

        try {
            $tables = DB::select('SHOW TABLES');

            if (empty($tables)) {
                return redirect()->route('backup.index')
                    ->with('error', 'Tidak ada tabel yang ditemukan untuk di-backup.');
            }

            $sqlDump = "-- Backup database: {$database}\n";
            $sqlDump .= "-- Tanggal: " . now()->format('Y-m-d H:i:s') . "\n\n";
            $sqlDump .= "SET FOREIGN_KEY_CHECKS=0;\n\n";

            foreach ($tables as $tableObj) {
                // Ambil nama tabel dari object (kolom pertama)
                $tableArray = (array) $tableObj;
                $tableName = reset($tableArray);

                // Struktur tabel
                $createTable = DB::select("SHOW CREATE TABLE `{$tableName}`");
                $createSql = $createTable[0]->{'Create Table'} ?? null;

                if ($createSql) {
                    $sqlDump .= "DROP TABLE IF EXISTS `{$tableName}`;\n";
                    $sqlDump .= $createSql . ";\n\n";
                }

                // Data tabel
                $rows = DB::table($tableName)->get();
                if ($rows->isEmpty()) {
                    continue;
                }

                foreach ($rows as $row) {
                    $columns = array_keys(get_object_vars($row));
                    $values = array_map(function ($value) {
                        if (is_null($value)) {
                            return 'NULL';
                        }

                        // Escape karakter spesial dan bungkus dengan tanda petik
                        $escaped = addslashes($value);
                        return "'" . $escaped . "'";
                    }, array_values(get_object_vars($row)));

                    $columnList = '`' . implode('`, `', $columns) . '`';
                    $valueList = implode(', ', $values);

                    $sqlDump .= "INSERT INTO `{$tableName}` ({$columnList}) VALUES ({$valueList});\n";
                }

                $sqlDump .= "\n";
            }

            $sqlDump .= "SET FOREIGN_KEY_CHECKS=1;\n";

            $fileName = 'backup-' . $database . '-' . now()->format('Ymd_His') . '.sql';

            ActivityLog::log('backup_database', null, 'Database backup generated');

            return response()->streamDownload(function () use ($sqlDump) {
                echo $sqlDump;
            }, $fileName, [
                'Content-Type' => 'application/sql',
            ]);
        } catch (\Throwable $e) {
            return redirect()->route('backup.index')
                ->with('error', 'Gagal membuat backup database: ' . $e->getMessage());
        }
    }
}

