<?php

namespace App\Jobs\Install;

use App\Abstracts\Job;
use App\Utilities\Versions;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class CopyFiles extends Job
{
    protected $alias;

    protected $path;

    protected $installed;

    /**
     * Create a new job instance.
     *
     * @param  $alias
     * @param  $path
     * @param  $installed  The version installed, to refuse a package of an older one
     */
    public function __construct($alias, $path, $installed = null)
    {
        $this->alias = $alias;
        $this->path = $path;
        $this->installed = $installed;
    }

    /**
     * Execute the job.
     *
     * @return string
     */
    public function handle()
    {
        if (! is_string($this->path) || ! preg_match(DownloadFile::TEMP_PATH, $this->path)) {
            throw new \Exception(trans('modules.errors.file_copy', ['module' => $this->alias]));
        }

        $source = storage_path('app/temp/' . $this->path);

        // Prevent path traversal: ensure source is strictly within the temp directory
        $temp_base = realpath(storage_path('app/temp'));
        $real_source = realpath($source);

        if (! $this->isPathWithinTempBase($real_source, $temp_base)) {
            throw new \Exception(trans('modules.errors.file_copy', ['module' => $this->alias]));
        }

        // The download server can send another version than the one asked for, so an older package is refused before
        // it is copied over the newer files, the database of which is already updated
        if ($this->isOlderThanInstalled($source)) {
            throw new \Exception(trans('modules.warning.latest_version', ['module' => $this->alias]));
        }

        $destination = $this->getDestination($source);

        // Move all files/folders from temp path
        if (!File::copyDirectory($source, $destination)) {
            throw new \Exception(trans('modules.errors.file_copy', ['module' => $this->alias]));
        }

        // Delete temp directory
        File::deleteDirectory($source);
    }

    protected function isPathWithinTempBase($real_source, $temp_base)
    {
        if (($real_source === false) || ($temp_base === false)) {
            return false;
        }

        $normalized_source = str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $real_source);
        $normalized_base = str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $temp_base);

        if (DIRECTORY_SEPARATOR === '\\') {
            $normalized_source = mb_strtolower($normalized_source);
            $normalized_base = mb_strtolower($normalized_base);
        }

        return str_starts_with(rtrim($normalized_source, DIRECTORY_SEPARATOR), rtrim($normalized_base, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR);
    }

    protected function isOlderThanInstalled($source): bool
    {
        if (empty($this->installed) || empty($version = Versions::getPackageVersion($this->alias, $source))) {
            return false;
        }

        return version_compare($version, $this->installed, '<');
    }

    protected function getDestination($source)
    {
        if ($this->alias == 'core') {
            return base_path();
        }

        if (!is_file($source . '/module.json')) {
            throw new \Exception(trans('modules.errors.file_copy', ['module' => $this->alias]));
        }

        $modules_path = config('module.paths.modules');

        // Create modules directory
        if (!File::isDirectory($modules_path)) {
            File::makeDirectory($modules_path);
        }

        $module_path = $modules_path . '/' . Str::studly($this->alias);

        // Create module directory
        if (!File::isDirectory($module_path)) {
            File::makeDirectory($module_path);
        }

        return $module_path;
    }
}
