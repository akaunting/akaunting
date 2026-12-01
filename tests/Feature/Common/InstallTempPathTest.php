<?php

namespace Tests\Feature\Common;

use App\Jobs\Install\CopyFiles;
use App\Jobs\Install\DownloadFile;
use App\Jobs\Install\UnzipFile;
use Illuminate\Support\Facades\File;
use Tests\Feature\FeatureTestCase;

class InstallTempPathTest extends FeatureTestCase
{
    protected string $alias = 'temp-path-test';

    protected string $folder;

    protected function setUp(): void
    {
        parent::setUp();

        $this->folder = 'temp-' . bin2hex(random_bytes(16));

        File::ensureDirectoryExists(storage_path('app/temp/' . $this->folder));
        File::put(storage_path('app/temp/' . $this->folder . '/marker.txt'), 'x');
    }

    protected function tearDown(): void
    {
        File::deleteDirectory(storage_path('app/temp/' . $this->folder));
        File::deleteDirectory(storage_path('app/temp/1/temp-path-test'));
        File::deleteDirectory(config('module.paths.modules') . '/TempPathTest');

        parent::tearDown();
    }

    public function testItShouldOnlyTakeTheNameOfADownloadFolder()
    {
        $this->assertSame(1, preg_match(DownloadFile::TEMP_PATH, $this->folder));

        foreach (['1/bulk_actions', 'temp-../../x', 'temp-' . str_repeat('a', 31)] as $path) {
            $this->assertSame(0, preg_match(DownloadFile::TEMP_PATH, $path));
        }
    }

    public function testItShouldNotCopyAnotherFolderOfTheTempFolder()
    {
        File::ensureDirectoryExists(storage_path('app/temp/1/temp-path-test'));
        File::put(storage_path('app/temp/1/temp-path-test/marker.txt'), 'x');

        try {
            $this->dispatch(new CopyFiles($this->alias, '1/temp-path-test'));

            $this->fail('The folder was copied');
        } catch (\Exception $e) {
            $this->assertSame(trans('modules.errors.file_copy', ['module' => $this->alias]), $e->getMessage());
        }

        $this->assertFileExists(storage_path('app/temp/1/temp-path-test/marker.txt'));
        $this->assertDirectoryDoesNotExist(config('module.paths.modules') . '/TempPathTest');

        $this->expectExceptionMessage(trans('modules.errors.unzip', ['module' => $this->alias]));

        $this->dispatch(new UnzipFile($this->alias, '1/temp-path-test'));
    }

    public function testItShouldNotCopyAFolderThatTheSessionDidNotDownload()
    {
        // The steps of the apps need an API key
        setting(['apps.api_key' => 'test-key']);
        setting()->save();

        foreach (['apps.unzip', 'apps.copy'] as $route) {
            $this->loginAs()
                ->withExceptionHandling()
                ->postJson(route($route), ['alias' => $this->alias, 'path' => $this->folder])
                ->assertUnprocessable()
                ->assertJsonValidationErrors('path');
        }

        // Another download of the same app in this session
        $this->loginAs()
            ->withExceptionHandling()
            ->withSession([$this->alias . '_install_path' => 'temp-' . str_repeat('a', 32)])
            ->postJson(route('apps.copy'), ['alias' => $this->alias, 'path' => $this->folder])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('path');

        $this->assertFileExists(storage_path('app/temp/' . $this->folder . '/marker.txt'));
        $this->assertDirectoryDoesNotExist(config('module.paths.modules') . '/TempPathTest');
    }

    public function testItShouldTakeTheFolderTheSessionDownloaded()
    {
        setting(['apps.api_key' => 'test-key']);
        setting()->save();

        // The folder has no zip, so the step fails after the validation
        $this->loginAs()
            ->withExceptionHandling()
            ->withSession([$this->alias . '_install_path' => $this->folder])
            ->postJson(route('apps.unzip'), ['alias' => $this->alias, 'path' => $this->folder])
            ->assertOk()
            ->assertJson(['success' => false]);
    }
}
