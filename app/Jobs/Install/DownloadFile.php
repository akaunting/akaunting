<?php

namespace App\Jobs\Install;

use App\Abstracts\Job;
use App\Traits\SiteApi;
use App\Utilities\Info;
use Illuminate\Support\Facades\File;

class DownloadFile extends Job
{
    use SiteApi;

    protected $alias;

    protected $version;

    /**
     * The name of the folder each download gets in the temp folder; the steps after it take only such a
     * name, not the other folders there, like the ones of the bulk actions.
     */
    public const TEMP_PATH = '/^temp-[a-f0-9]{32}$/';

    /**
     * Create a new job instance.
     *
     * @param  $alias
     * @param  $version
     */
    public function __construct($alias, $version)
    {
        $this->alias = $alias;
        $this->version = $version;
    }

    /**
     * Execute the job.
     *
     * @return string
     */
    public function handle()
    {
        if (!$response = static::getResponse('GET', $this->getUrl(), ['timeout' => 50, 'track_redirects' => true])) {
            throw new \Exception(trans('modules.errors.download', ['module' => $this->alias]));
        }

        $file = $response->getBody()->getContents();

        $json = json_decode($file);

        if (is_object($json)) {
            throw new \Exception($json->message);
        }

        $path = 'temp-' . bin2hex(random_bytes(16));
        $temp_path = storage_path('app/temp/' . $path);

        $file_path = $temp_path . '/upload.zip';

        // Create tmp directory
        if (!File::isDirectory($temp_path)) {
            File::makeDirectory($temp_path, 0755, true);
        }

        // Add content to the Zip file
        $uploaded = is_int(file_put_contents($file_path, $file)) ? true : false;

        if (!$uploaded) {
            throw new \Exception(trans('modules.errors.download', ['module' => $this->alias]));
        }

        return $path;
    }

    protected function getUrl()
    {
        if ($this->alias == 'core') {
            $info = Info::all();

            $url = 'core/download/' . $this->version . '/' . $info['php'] . '/' . $info['mysql'];
        } else {
            $url = 'apps/' . $this->alias . '/download/' . $this->version . '/' . version('short') . '/' . setting('apps.api_key');
        }

        return $url;
    }
}
