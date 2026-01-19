<?php

declare(strict_types=1);

namespace Accelade\Panel\Facades;

use Accelade\Panel\Panel as PanelInstance;
use Accelade\Panel\PanelManager;
use Illuminate\Support\Facades\Facade;

/**
 * @method static PanelManager register(PanelInstance $panel)
 * @method static PanelInstance|null get(string $id)
 * @method static array all()
 * @method static PanelManager setDefault(string $id)
 * @method static PanelInstance|null getDefault()
 * @method static PanelManager setCurrent(string $id)
 * @method static PanelInstance|null getCurrent()
 * @method static string|null getCurrentId()
 * @method static PanelManager registerTheme(string $id, string $themeClass)
 * @method static \Accelade\Panel\Contracts\ThemeInterface|null getTheme(string $id)
 * @method static array getThemes()
 * @method static PanelInstance|null resolvePanel()
 * @method static bool hasPanel(string $id)
 * @method static PanelManager forgetPanel(string $id)
 *
 * @see \Accelade\Panel\PanelManager
 */
class Panel extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'accelade.panel';
    }
}
