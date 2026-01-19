# Resources

Resources provide a simple way to build CRUD interfaces for your Eloquent models.

## Creating a Resource

```php
use Accelade\Panel\Resources\Resource;

class PostResource extends Resource
{
    protected static ?string $model = Post::class;

    protected static ?string $navigationIcon = 'heroicon-o-newspaper';

    protected static ?string $navigationLabel = 'Posts';

    protected static ?int $navigationSort = 1;
}
```

## Registering Resources

Register resources with your panel:

```php
Panel::make('admin')
    ->resources([
        PostResource::class,
        UserResource::class,
        CategoryResource::class,
    ]);
```

## Resource Configuration

### Model & Navigation

```php
class PostResource extends Resource
{
    // The Eloquent model
    protected static ?string $model = Post::class;

    // Navigation settings
    protected static ?string $navigationIcon = 'heroicon-o-newspaper';
    protected static ?string $navigationLabel = 'Posts';
    protected static ?string $navigationGroup = 'Content';
    protected static ?int $navigationSort = 1;

    // Badge on navigation
    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }
}
```

### URL Slug

```php
class PostResource extends Resource
{
    protected static ?string $slug = 'blog-posts';  // /admin/blog-posts
}
```

### Record Title

```php
class PostResource extends Resource
{
    protected static ?string $recordTitleAttribute = 'title';

    // Or use a method for complex titles
    public static function getRecordTitle(?Model $record): ?string
    {
        return $record?->title . ' by ' . $record?->author->name;
    }
}
```

## Table Definition

Define the table columns for the list view:

```php
use Accelade\Tables\Columns\TextColumn;
use Accelade\Tables\Columns\ImageColumn;
use Accelade\Tables\Columns\BadgeColumn;

class PostResource extends Resource
{
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('thumbnail')
                    ->circular(),

                TextColumn::make('title')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('author.name')
                    ->label('Author')
                    ->searchable(),

                BadgeColumn::make('status')
                    ->colors([
                        'draft' => 'gray',
                        'published' => 'success',
                        'archived' => 'warning',
                    ]),

                TextColumn::make('published_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'draft' => 'Draft',
                        'published' => 'Published',
                        'archived' => 'Archived',
                    ]),
            ])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                BulkDeleteAction::make(),
            ]);
    }
}
```

## Form Definition

Define the form schema for create/edit:

```php
use Accelade\Forms\Components\TextInput;
use Accelade\Forms\Components\RichEditor;
use Accelade\Forms\Components\Select;
use Accelade\Forms\Components\FileUpload;

class PostResource extends Resource
{
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('title')
                    ->required()
                    ->maxLength(255),

                TextInput::make('slug')
                    ->required()
                    ->unique(ignoreRecord: true),

                Select::make('category_id')
                    ->relationship('category', 'name')
                    ->searchable()
                    ->preload(),

                RichEditor::make('content')
                    ->columnSpanFull(),

                FileUpload::make('thumbnail')
                    ->image()
                    ->directory('posts'),

                Select::make('status')
                    ->options([
                        'draft' => 'Draft',
                        'published' => 'Published',
                    ])
                    ->default('draft'),
            ]);
    }
}
```

## Infolist Definition

Define read-only display for view pages:

```php
use Accelade\Infolists\Components\TextEntry;
use Accelade\Infolists\Components\ImageEntry;

class PostResource extends Resource
{
    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                ImageEntry::make('thumbnail')
                    ->circular(),

                TextEntry::make('title'),

                TextEntry::make('author.name'),

                TextEntry::make('content')
                    ->html(),

                TextEntry::make('created_at')
                    ->dateTime(),
            ]);
    }
}
```

## Pages

Resources automatically create these pages:
- **List** - Table view of all records
- **Create** - Form to create new records
- **Edit** - Form to edit existing records
- **View** - Read-only display (optional)

### Custom Pages

```php
class PostResource extends Resource
{
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPosts::route('/'),
            'create' => Pages\CreatePost::route('/create'),
            'edit' => Pages\EditPost::route('/{record}/edit'),
            'view' => Pages\ViewPost::route('/{record}'),
            'analytics' => Pages\PostAnalytics::route('/{record}/analytics'),
        ];
    }
}
```

## Authorization

Resources automatically check policies:

```php
class PostPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('view posts');
    }

    public function create(User $user): bool
    {
        return $user->can('create posts');
    }

    public function update(User $user, Post $post): bool
    {
        return $user->can('edit posts');
    }

    public function delete(User $user, Post $post): bool
    {
        return $user->can('delete posts');
    }
}
```
