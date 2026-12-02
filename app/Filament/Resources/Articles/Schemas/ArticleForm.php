<?php

namespace App\Filament\Resources\Articles\Schemas;

use App\Enums\ArticleType;
use App\Enums\AssetKind;
use App\Filament\Resources\Assets\Components\AssetPicker;
use Filament\Actions\Action;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Str;

class ArticleForm
{
    /**
     * Formatting available in article text. Matches what the site's paper layout styles.
     *
     * @var list<list<string>>
     */
    private const TOOLBAR = [
        ['bold', 'italic', 'link'],
        ['h2', 'h3', 'h4'],
        ['bulletList', 'orderedList', 'blockquote'],
        ['undo', 'redo'],
    ];

    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Grid::make(1)
                    ->columnSpan(2)
                    ->schema([
                        self::headingSection(),
                        self::teaserSection(),
                        self::bodySection(),
                        self::listingSection(),
                    ]),
                Grid::make(1)
                    ->columnSpan(1)
                    ->schema([
                        self::publishingSection(),
                        self::seoSection(),
                    ]),
            ]);
    }

    private static function headingSection(): Section
    {
        return Section::make('Heading')
            ->schema([
                TextInput::make('title')
                    ->required()
                    ->maxLength(255)
                    ->live(onBlur: true)
                    ->afterStateUpdated(function (Get $get, Set $set, ?string $state, string $operation): void {
                        if ($operation === 'create' && blank($get('slug'))) {
                            $set('slug', Str::slug((string) $state));
                        }
                    }),
                TextInput::make('subtitle')
                    ->required()
                    ->maxLength(255)
                    ->helperText('Shown in red under the title.'),
                TextInput::make('deck')
                    ->maxLength(255)
                    ->helperText('Optional extra line under the subtitle, used on open letters.'),
                Grid::make(2)->schema([
                    TextInput::make('category')
                        ->required()
                        ->maxLength(255)
                        ->live(onBlur: true)
                        ->afterStateUpdated(function (Get $get, Set $set, ?string $state): void {
                            if (blank($get('running_head'))) {
                                $set('running_head', 'WAIHENYA TIDBITS / '.Str::upper((string) $state));
                            }
                        })
                        ->helperText('E.g. LEADERSHIP. Shown on the blog listing.'),
                    TextInput::make('running_head')
                        ->required()
                        ->maxLength(255)
                        ->helperText('The red line at the top of each page.'),
                ]),
                TextInput::make('byline')
                    ->required()
                    ->maxLength(255)
                    ->default('WAIHENYA TIDBITS'),
            ]);
    }

    private static function teaserSection(): Section
    {
        return Section::make('Home page teaser')
            ->description('The two short columns shown on the article card in the home page carousel.')
            ->collapsible()
            ->schema([
                Grid::make(2)->schema([
                    RichEditor::make('teaser_left')
                        ->label('Left column')
                        ->toolbarButtons(self::TOOLBAR)
                        ->required(),
                    RichEditor::make('teaser_right')
                        ->label('Right column')
                        ->toolbarButtons(self::TOOLBAR)
                        ->required(),
                ]),
            ]);
    }

    private static function bodySection(): Section
    {
        return Section::make('Article pages')
            ->description('Each page is printed as a sheet with two columns. Short articles use one page; open letters can use several.')
            ->schema([
                Repeater::make('body_pages')
                    ->hiddenLabel()
                    ->schema([
                        Grid::make(2)->schema([
                            RichEditor::make('left')
                                ->label('Left column')
                                ->toolbarButtons(self::TOOLBAR)
                                ->required(),
                            RichEditor::make('right')
                                ->label('Right column')
                                ->toolbarButtons(self::TOOLBAR)
                                ->required(),
                        ]),
                    ])
                    ->itemLabel('Page')
                    ->itemNumbers()
                    ->addActionLabel('Add page')
                    ->minItems(1)
                    ->defaultItems(1)
                    ->reorderableWithButtons()
                    ->collapsible()
                    ->required(),
            ]);
    }

    private static function listingSection(): Section
    {
        return Section::make('Blog listing')
            ->description('How the article appears when it is the featured article on the blog page.')
            ->collapsible()
            ->collapsed()
            ->schema([
                TextInput::make('feature_overline')
                    ->maxLength(255)
                    ->helperText('Small red line above the featured heading. Defaults to the category.'),
                TextInput::make('feature_heading')
                    ->maxLength(255)
                    ->helperText('Large featured heading. Use <br /> for a line break and <em>…</em> for the red italic part. Defaults to the title.'),
                Textarea::make('excerpt')
                    ->rows(3)
                    ->helperText('Short summary under the featured heading. Defaults to the subtitle.'),
            ]);
    }

    private static function publishingSection(): Section
    {
        return Section::make('Publishing')
            ->schema([
                Select::make('type')
                    ->options(ArticleType::class)
                    ->default(ArticleType::Article)
                    ->required()
                    ->live()
                    ->helperText('Open letters show their date, number each page and can link a PDF.'),
                TextInput::make('slug')
                    ->required()
                    ->maxLength(255)
                    ->alphaDash()
                    ->unique(ignoreRecord: true)
                    ->prefix('/blog/'),
                DateTimePicker::make('published_at')
                    ->label('Publish date')
                    ->seconds(false)
                    ->suffixAction(
                        Action::make('setPublishDateToNow')
                            ->label('Now')
                            ->icon(Heroicon::OutlinedClock)
                            ->tooltip('Set to the current time')
                            ->action(fn (Set $set) => $set('published_at', now()->toDateTimeString())),
                    )
                    ->helperText('Nairobi time. Leave empty to keep as a draft; a future date schedules it.'),
                Toggle::make('is_featured')
                    ->label('Feature on the blog page')
                    ->helperText('The newest featured article leads the blog page.'),
                AssetPicker::make('pdf_asset_id', 'pdfAsset', AssetKind::Document)
                    ->label('Original PDF')
                    ->visible(fn (Get $get): bool => $get('type') === ArticleType::OpenLetter || $get('type') === ArticleType::OpenLetter->value),
            ]);
    }

    private static function seoSection(): Section
    {
        return Section::make('Search engines')
            ->collapsible()
            ->collapsed()
            ->schema([
                Textarea::make('meta_description')
                    ->rows(3)
                    ->maxLength(255)
                    ->helperText('Shown in search results. Defaults to the subtitle.'),
            ]);
    }
}
