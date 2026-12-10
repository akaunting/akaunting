<?php

namespace Tests\Feature\Common;

use App\Jobs\Install\CopyFiles;
use App\Jobs\Install\FinishUpdate;
use App\Utilities\Versions;
use Illuminate\Support\Facades\File;
use Tests\Feature\FeatureTestCase;

/**
 * The download server can send another version than the one asked for, so the update goes by the version of the files
 * that came down: an older one is not copied, a newer one is finished for its own version.
 */
class UpdateVersionTest extends FeatureTestCase
{
    protected string $alias = 'update-version-test';

    protected string $folder;

    protected function setUp(): void
    {
        parent::setUp();

        $this->folder = 'temp-' . bin2hex(random_bytes(16));
    }

    protected function tearDown(): void
    {
        File::deleteDirectory(storage_path('app/temp/' . $this->folder));
        File::deleteDirectory(config('module.paths.modules') . '/UpdateVersionTest');

        parent::tearDown();
    }

    public function testItShouldNotRunTheUpdateOfTheCoreToTheInstalledOrAnOlderVersion()
    {
        foreach ([version('short'), '1.0.0'] as $version) {
            $this->loginAs()
                ->get(route('updates.run', ['alias' => 'core', 'version' => $version]))
                ->assertRedirect();

            $this->assertFlashLevel('warning');
        }

        $this->loginAs()
            ->get(route('updates.run', ['alias' => 'core', 'version' => '99.0.0']))
            ->assertOk();
    }

    public function testItShouldReadTheVersionOfAPackage()
    {
        $this->assertSame(version('short'), Versions::getPackageVersion('core', base_path()));

        $source = storage_path('app/temp/' . $this->folder);

        File::ensureDirectoryExists($source . '/config');
        File::put($source . '/config/version.php', "<?php\n\nreturn [\n    'major'     =>  '3',\n    'minor'     =>  '2',\n    'patch'     =>  '4',\n];\n");
        File::put($source . '/module.json', json_encode(['alias' => $this->alias, 'version' => '1.2.0']));

        $this->assertSame('3.2.4', Versions::getPackageVersion('core', $source));
        $this->assertSame('1.2.0', Versions::getPackageVersion($this->alias, $source));

        // Not a package
        File::delete([$source . '/config/version.php', $source . '/module.json']);

        $this->assertNull(Versions::getPackageVersion('core', $source));
        $this->assertNull(Versions::getPackageVersion($this->alias, $source));
    }

    public function testItShouldNotCopyAnOlderPackageOverTheInstalledFiles()
    {
        $this->createPackage('1.0.0');

        try {
            $this->dispatch(new CopyFiles($this->alias, $this->folder, '2.0.0'));

            $this->fail('The older package was copied');
        } catch (\Exception $e) {
            $this->assertSame(trans('modules.warning.latest_version', ['module' => $this->alias]), $e->getMessage());
        }

        $this->assertDirectoryDoesNotExist(config('module.paths.modules') . '/UpdateVersionTest');
        $this->assertFileExists(storage_path('app/temp/' . $this->folder . '/module.json'));
    }

    public function testItShouldCopyThePackageOfTheSameOrANewerVersion()
    {
        foreach (['1.0.0', '0.9.0'] as $installed) {
            $this->createPackage('1.0.0');

            $this->dispatch(new CopyFiles($this->alias, $this->folder, $installed));

            $this->assertFileExists(config('module.paths.modules') . '/UpdateVersionTest/module.json');
        }

        // The installs of the apps and Cloud give no version
        $this->createPackage('1.0.0');

        $this->dispatch(new CopyFiles($this->alias, $this->folder));

        $this->assertFileExists(config('module.paths.modules') . '/UpdateVersionTest/module.json');
    }

    public function testItShouldFinishTheUpdateForTheVersionOfTheCopiedFiles()
    {
        $installed = version('short');

        // A newer version came down than the one asked for
        $this->assertSame($installed, (new FinishUpdate('core', '1.0.1', '1.0.0', company_id()))->getNewVersion());

        // The version asked for
        $this->assertSame($installed, (new FinishUpdate('core', $installed, '1.0.0', company_id()))->getNewVersion());

        // Files older than the version asked for are not taken for it, so the update fails as before
        $this->assertSame('99.0.0', (new FinishUpdate('core', '99.0.0', '1.0.0', company_id()))->getNewVersion());
    }

    protected function createPackage(string $version): void
    {
        $source = storage_path('app/temp/' . $this->folder);

        File::ensureDirectoryExists($source);
        File::put($source . '/module.json', json_encode(['alias' => $this->alias, 'version' => $version]));
    }
}
