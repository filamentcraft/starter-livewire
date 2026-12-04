<?php

declare(strict_types=1);

namespace App\Website;

use App\Models\Team;
use FilamentCraft\Editor\EditorUrl;
use FilamentCraft\Enums\EditorPanel;
use FilamentCraft\Enums\RegionName;
use FilamentCraft\Enums\SiteStatus;
use FilamentCraft\Enums\TemplateStatus;
use FilamentCraft\Models\Site;
use FilamentCraft\Models\Submission;
use FilamentCraft\Models\Template;
use FilamentCraft\Theming\Presets\ThemePresetCatalog;

/**
 * Everything the Website page shows, shared by every front end of the kit.
 */
final readonly class WebsiteOverview
{
    public function __construct(private ThemePresetCatalog $catalog) {}

    /**
     * @return array<string, mixed>
     */
    public function for(Team $team, Site $site): array
    {
        $isLive = $site->status === SiteStatus::Live;
        $pages = $this->pages($site, $isLive);
        $undo = $this->catalog->latestRestorable($site);

        return [
            'name' => $site->name,
            'status' => $site->status->value,
            'statusLabel' => $site->status->getLabel(),
            'isLive' => $isLive,
            'url' => route('website.public', ['tenantSlug' => $team->slug]),
            'editUrl' => EditorUrl::to($site),
            'themesUrl' => EditorUrl::to($site, open: EditorPanel::Themes),
            'lookPreviewUrls' => collect(WebsiteLook::cases())
                ->mapWithKeys(fn (WebsiteLook $look): array => [$look->value => EditorUrl::to($site, preset: (new WebsiteLookPreset($look))->slug())])
                ->all(),
            'unreadSubmissions' => Submission::query()->forSite($site)->unread()->count(),
            'latestSubmissions' => Submission::query()
                ->forSite($site)
                ->latest()
                ->limit(3)
                ->get()
                ->map(fn (Submission $submission): array => [
                    'id' => $submission->getKey(),
                    'typeLabel' => $submission->type->getLabel(),
                    'sender' => $submission->sender(),
                    'excerpt' => $submission->excerpt(),
                    'isRead' => $submission->isRead(),
                    'receivedAt' => $submission->created_at->diffForHumans(),
                ])
                ->all(),
            'regions' => collect([RegionName::Announcement, RegionName::Header, RegionName::Footer])
                ->filter(fn (RegionName $region): bool => in_array($region->value, config('filamentcraft.regions.enabled', []), true))
                ->map(fn (RegionName $region): array => [
                    'name' => $region->getLabel(),
                    'editUrl' => EditorUrl::to($site, $region),
                ])
                ->filter(fn (array $region): bool => $region['editUrl'] !== null)
                ->values()
                ->all(),
            'pages' => $pages,
            'pendingChanges' => count(array_filter($pages, fn (array $page): bool => $page['hasUnpublishedChanges'])),
            'look' => $this->currentLook($site)?->value,
            'canUndoLook' => $undo !== null,
            'undoLookLabel' => $undo?->label,
        ];
    }

    /**
     * The looks a team can pick, as cards.
     *
     * @return list<array<string, mixed>>
     */
    public function looks(): array
    {
        return array_map(function (WebsiteLook $look): array {
            $card = $this->catalog->card(null, new WebsiteLookPreset($look));

            return [
                'value' => $look->value,
                'label' => $card->name,
                'description' => $card->description,
                'screenshot' => $card->screenshots[0] ?? null,
                'colors' => $card->colors,
                'headingFont' => $card->headingFont,
                'bodyFont' => $card->bodyFont,
                'pageCount' => $card->pageCount,
            ];
        }, WebsiteLook::cases());
    }

    /**
     * The look the site's design still matches, or null once it was customized.
     */
    public function currentLook(Site $site): ?WebsiteLook
    {
        $applied = WebsiteLook::tryFrom((string) $this->catalog->currentSlug($site));

        if ($applied !== null && ! $this->catalog->customized($site, new WebsiteLookPreset($applied))) {
            return $applied;
        }

        foreach (WebsiteLook::cases() as $look) {
            if (! $this->catalog->customized($site, new WebsiteLookPreset($look))) {
                return $look;
            }
        }

        return null;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function pages(Site $site, bool $isLive): array
    {
        return Template::query()
            ->forSite($site->getKey())
            ->notVariant()
            ->orderByRaw('id = ? desc', [$site->homepage_template_id])
            ->orderBy('id')
            ->get()
            ->map(function (Template $template) use ($site, $isLive): array {
                $isHomepage = $template->getKey() === $site->homepage_template_id;
                $isPublished = $template->status === TemplateStatus::Published;

                return [
                    'id' => $template->getKey(),
                    'name' => $template->name,
                    'path' => $isHomepage ? '/' : '/'.$template->slug,
                    'isHomepage' => $isHomepage,
                    'isPublished' => $isPublished,
                    'hasUnpublishedChanges' => $isPublished && $template->head_revision_id !== $template->published_revision_id,
                    'updatedAt' => $template->updated_at?->diffForHumans(),
                    'editUrl' => EditorUrl::to($template->setRelation('site', $site)),
                    'url' => $isLive && $isPublished ? $template->publicUrl() : null,
                ];
            })
            ->all();
    }
}
