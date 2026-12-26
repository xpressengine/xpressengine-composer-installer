<?php

use Composer\Composer;
use Composer\Config;
use Composer\Downloader\DownloadManager;
use Composer\IO\NullIO;
use Composer\Package\Package;
use PHPUnit\Framework\TestCase;
use Xpressengine\Installer\XpressengineInstaller;

class XpressengineInstallerTest extends TestCase
{
    public function testPluginInstallPath(): void
    {
        $installer = $this->getInstaller();

        $package = new Package('xe-foo/bar', '1.0.0.0', '1.0.0');
        $path = $installer->getInstallPath($package);

        $this->assertSame('plugins/bar', $path);
    }

    public function testSupportsReturnsTrueWhenRightPackageType(): void
    {
        $installer = $this->getInstaller();

        $this->assertFalse($installer->supports('foobar-plugin'));
        $this->assertTrue($installer->supports('xpressengine-plugin'));
    }

    private function getInstaller(): XpressengineInstaller
    {
        $io = new NullIO();
        $composer = new Composer();
        $composer->setConfig(new Config());
        $composer->setDownloadManager(new DownloadManager($io));

        return new XpressengineInstaller($io, $composer);
    }
}
