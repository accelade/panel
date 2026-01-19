# Pages

Pages are standalone views in your panel that don't belong to a specific resource.

## Creating a Page

```php
use Accelade\Panel\Pages\Page;

class Dashboard extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-home';

    protected static ?string $navigationLabel = 'Dashboard';

    protected static ?int $navigationSort = 0;

    protected static string $view = 'panel.pages.dashboard';
}
```

## Registering Pages

Register pages with your panel:

```php
Panel::make('admin')
    ->pages([
        Dashboard::class,
        Settings::class,
        Profile::class,
    ]);
```

## Page Configuration

### Navigation

```php
class Settings extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-cog';
    protected static ?string $navigationLabel = 'Settings';
    protected static ?string $navigationGroup = 'System';
    protected static ?int $navigationSort = 100;

    // Hide from navigation but still accessible
    protected static bool $shouldRegisterNavigation = false;
}
```

### URL Slug

```php
class Settings extends Page
{
    protected static ?string $slug = 'app-settings';  // /admin/app-settings
}
```

### Title & Heading

```php
class Settings extends Page
{
    protected static ?string $title = 'Application Settings';

    public function getHeading(): string
    {
        return 'Configure Your Application';
    }

    public function getSubheading(): ?string
    {
        return 'Manage your application preferences';
    }
}
```

## Dashboard Page

Create a dashboard with widgets:

```php
use Accelade\Panel\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    protected function getHeaderWidgets(): array
    {
        return [
            StatsOverviewWidget::class,
        ];
    }

    protected function getWidgets(): array
    {
        return [
            RecentOrdersWidget::class,
            SalesChartWidget::class,
            TopProductsWidget::class,
        ];
    }

    protected function getColumns(): int
    {
        return 2;
    }
}
```

## Page with Form

Create a settings page with a form:

```php
use Accelade\Panel\Pages\Page;
use Accelade\Forms\Components\TextInput;
use Accelade\Forms\Components\Toggle;
use Accelade\Forms\Concerns\InteractsWithForms;

class Settings extends Page
{
    use InteractsWithForms;

    public ?array $data = [];

    protected static string $view = 'panel.pages.settings';

    public function mount(): void
    {
        $this->form->fill([
            'site_name' => config('app.name'),
            'maintenance_mode' => app()->isDownForMaintenance(),
        ]);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('site_name')
                    ->required(),

                TextInput::make('contact_email')
                    ->email()
                    ->required(),

                Toggle::make('maintenance_mode')
                    ->label('Enable Maintenance Mode'),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();

        // Save settings...

        $this->notify('success', 'Settings saved successfully.');
    }
}
```

```blade
{{-- resources/views/panel/pages/settings.blade.php --}}
<x-panel::page>
    <form wire:submit="save">
        {{ $this->form }}

        <x-panel::button type="submit">
            Save Settings
        </x-panel::button>
    </form>
</x-panel::page>
```

## Page with Actions

Add header actions to your page:

```php
use Accelade\Actions\Action;

class Reports extends Page
{
    protected function getHeaderActions(): array
    {
        return [
            Action::make('export')
                ->label('Export PDF')
                ->icon('heroicon-o-document-arrow-down')
                ->action(fn () => $this->exportPdf()),

            Action::make('refresh')
                ->label('Refresh Data')
                ->icon('heroicon-o-arrow-path')
                ->action(fn () => $this->refreshData()),
        ];
    }
}
```

## Custom Page Views

Create a custom Blade view for your page:

```blade
{{-- resources/views/panel/pages/custom-page.blade.php --}}
<x-panel::page>
    <x-slot:header>
        <h1 class="text-2xl font-bold">{{ $this->getHeading() }}</h1>
        @if ($this->getSubheading())
            <p class="text-gray-600">{{ $this->getSubheading() }}</p>
        @endif
    </x-slot:header>

    <div class="grid gap-6">
        {{-- Header Widgets --}}
        @foreach ($this->getHeaderWidgets() as $widget)
            @livewire($widget)
        @endforeach

        {{-- Main Content --}}
        <x-panel::card>
            <x-slot:header>
                <h2>Recent Activity</h2>
            </x-slot:header>

            {{-- Your content here --}}
        </x-panel::card>

        {{-- Footer Widgets --}}
        @foreach ($this->getFooterWidgets() as $widget)
            @livewire($widget)
        @endforeach
    </div>
</x-panel::page>
```

## Authorization

Control access to pages:

```php
class AdminSettings extends Page
{
    public static function canAccess(): bool
    {
        return auth()->user()?->hasRole('admin');
    }
}
```

Or use policies:

```php
class AdminSettings extends Page
{
    protected static string $policy = AdminSettingsPolicy::class;
}
```
