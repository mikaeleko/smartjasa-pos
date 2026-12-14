<?php

namespace App\Http\Controllers;

use App\Enums\DateFormat;
use App\Http\Requests\GeneralSettingsRequest;
use App\Http\Requests\MailSettingRequest;
use App\Models\GeneralSetting;
use App\Repositories\BusinessModulesRepository;
use App\Repositories\CurrencyRepository;
use App\Repositories\GeneralSettingRepository;
use App\Repositories\ShopRepository;
use Exception;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function generalSettings()
    {
        $generalSettings = GeneralSettingRepository::query()->whereNull('shop_id')->latest()->first();
        $currencies = CurrencyRepository::query()->whereNull('shop_id')->get();
        if ($this->mainShop()) {
            $generalSettings = GeneralSettingRepository::query()->where('shop_id', $this->mainShop()->id)->first();
            $currencies = CurrencyRepository::query()->where('shop_id', $this->mainShop()->id)->get();
        }

        $dateFormats = DateFormat::cases();

        $zones = [];
        $timestamp = time();
        foreach (timezone_identifiers_list() as $key => $zone) {
            date_default_timezone_set($zone);
            $zones[$key]['zone'] = $zone;
            $zones[$key]['diff_from_GMT'] = 'UTC/GMT ' . date('P', $timestamp);
        }
        return view('settings.general', compact('generalSettings', 'zones', 'currencies', 'dateFormats'));
    }

    public function store(GeneralSettingsRequest $request, GeneralSetting $generalSetting)
    {
        if (app()->environment('local')) {
            return back()->with('error', 'This section is not available for demo version!');
        }
        GeneralSettingRepository::updateByRequest($request, $generalSetting);
        if (env('APP_TIMEZONE') != $request->timezone) {
            $this->setEnv('APP_TIMEZONE', $request->timezone);
        }

        return back()->with('success', 'Settings updated successfully!');
    }

    public function mailSettings()
    {
        return view('settings.mail');
    }

    public function mailSettingsStore(MailSettingRequest $request)
    {
        // Di Cloud Run tidak ada file .env; email diatur lewat environment variable.
        if (! is_file(app()->environmentFilePath())) {
            return back()->with('error', 'Mail settings are managed by server environment variables.');
        }
        cache()->flush();
        $environmentSet = [
            'MAIL_MAILER' => 'smtp',
            'MAIL_HOST' => $request->host,
            'MAIL_PORT' => $request->port,
            'MAIL_FROM_ADDRESS' => $request->email_from,
            'MAIL_FROM_NAME' => $request->from_name,
            'MAIL_ENCRYPTION' => $request->encryption,
            'MAIL_USERNAME' => $request->username,
            'MAIL_PASSWORD' => $request->password,
        ];

        foreach ($environmentSet as $key => $value) {
            $this->setEnv($key, $value);
        }

        return back()->with('success', 'Mail settings uploaded successfully');
    }

    public function databaseBackup()
    {
        $connection = config('database.connections.' . config('database.default'));

        if (!Storage::disk('local')->exists('backups')) {
            Storage::disk('local')->makeDirectory('backups');
        }
        $backupPath = storage_path('app/backups/backup_' . date('Y-m-d_H-i-s') . '.sql');

        $target = !empty($connection['unix_socket'])
            ? '--socket=' . escapeshellarg($connection['unix_socket'])
            : '-h ' . escapeshellarg($connection['host']) . ' -P ' . escapeshellarg($connection['port']);

        // Password lewat environment supaya tidak terlihat di daftar proses.
        putenv('MYSQL_PWD=' . $connection['password']);
        $command = '"$(command -v mariadb-dump || command -v mysqldump)" ' . $target
            . ' -u ' . escapeshellarg($connection['username'])
            . ' --result-file=' . escapeshellarg($backupPath)
            . ' ' . escapeshellarg($connection['database'])
            . ' 2>&1';
        exec($command, $output, $exitCode);
        putenv('MYSQL_PWD');

        if ($exitCode !== 0) {
            Log::error('Database backup failed: ' . implode(' ', $output));
            if (is_file($backupPath)) {
                unlink($backupPath);
            }
            return back()->with('error', 'Database backup failed. Please use your hosting backup feature.');
        }

        return response()->download($backupPath)->deleteFileAfterSend(true);
    }

    public function themeSettings($mode)
    {
        if ($this->mainShop()) {
            GeneralSettingRepository::query()->where('shop_id', $this->mainShop()->id)->update(['dark_mode' => $mode]);
        } else {
            GeneralSettingRepository::query()->whereNull('shop_id')->update(['dark_mode' => $mode]);
        }
        return back()->with('success', 'Theme settings updated successfully!');
    }

    public function businessModules()
    {
        $businessModules = BusinessModulesRepository::getAll();
        $modules = $this->mainShop()->shopCategory->businessModules;
        if ($this->mainShop()->businessModules) {
            $modules = $this->mainShop()->businessModules;
        }
        return view('settings.business_modules', compact('businessModules', 'modules'));
    }

    public function businessModulesUpdate(Request $request)
    {
        ShopRepository::businessModuleUpdateByRequest($request, $this->mainShop());
        return back()->with('success', 'Business module successfully chanaged');
    }

    protected function setEnv($key, $value): bool
    {
        try {
            $envFile = app()->environmentFilePath();
            if (! is_file($envFile)) {
                return false;
            }
            $str = file_get_contents($envFile);

            // Check if the key exists in the .env file
            if (strpos($str, "{$key}=") === false) {
                $str .= "{$key}=\"{$value}\"\n";
            } else {
                $str = preg_replace("/{$key}=.*/", "{$key}=\"{$value}\"", $str);
            }

            // Trim both key and value to remove leading/trailing whitespaces
            $str = rtrim($str) . "\n";

            // Update the .env file
            file_put_contents($envFile, $str);

            return true;
        } catch (Exception $e) {
            // Log or report the exception
            Log::error("Error updating environment variable: {$e->getMessage()}");
            return false;
        }
    }
}
