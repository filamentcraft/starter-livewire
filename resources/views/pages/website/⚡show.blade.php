<?php

use App\Actions\Website\ChangeWebsiteLook;
use App\Actions\Website\CreateWebsite;
use App\Models\Team;
use App\Website\WebsiteLook;
use App\Website\WebsiteOverview;
use FilamentCraft\Models\Site;
use Flux\Flux;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Website')] class extends Component {
    public Team $team;

    public string $look = '';

    public function mount(): void
    {
        $this->team = Auth::user()->currentTeam;

        Gate::authorize('manageWebsite', $this->team);

        $this->look = WebsiteLook::default()->value;
    }

    public function createWebsite(CreateWebsite $createWebsite): void
    {
        Gate::authorize('manageWebsite', $this->team);

        $validated = $this->validate([
            'look' => ['required', Rule::enum(WebsiteLook::class)],
        ]);

        $createWebsite->handle($this->team, WebsiteLook::from($validated['look']));

        unset($this->website);

        Flux::toast(variant: 'success', text: __('Website created.'));
    }

    public function setLive(bool $live): void
    {
        $site = $this->site();

        if ($live) {
            $site->markLive();

            Flux::toast(variant: 'success', text: __('Website is live.'));
        } else {
            $site->archive();

            Flux::toast(variant: 'success', text: __('Website is offline.'));
        }

        unset($this->website);
    }

    public function changeLook(string $look, ChangeWebsiteLook $changeLook): void
    {
        $site = $this->site();
        $choice = WebsiteLook::tryFrom($look) ?? abort(422);

        $changeLook->handle($site, $choice);

        unset($this->website);

        Flux::toast(variant: 'success', text: __('Your website now uses the :look look.', ['look' => $choice->label()]));
    }

    public function undoLook(ChangeWebsiteLook $changeLook): void
    {
        if ($changeLook->undo($this->site())) {
            Flux::toast(variant: 'success', text: __('Look change undone.'));
        }

        unset($this->website);
    }

    /**
     * @return list<array<string, mixed>>
     */
    #[Computed]
    public function looks(): array
    {
        return app(WebsiteOverview::class)->looks();
    }

    /**
     * @return array<string, mixed>|null
     */
    #[Computed]
    public function website(): ?array
    {
        $site = $this->team->website();

        return $site === null ? null : app(WebsiteOverview::class)->for($this->team, $site);
    }

    private function site(): Site
    {
        Gate::authorize('manageWebsite', $this->team);

        return $this->team->website() ?? abort(404);
    }
}; ?>

<div class="mx-auto flex w-full max-w-6xl flex-col gap-10">
    @if ($this->website === null)
        <section class="flex flex-col gap-6">
            <div>
                <flux:heading size="xl" level="1">{{ __('Create your website') }}</flux:heading>
                <flux:subheading size="lg">
                    {{ __('Pick a look for :team. You get a Home, Services, About and Contact page, ready to edit. Colors, fonts and every word can change later.', ['team' => $team->name]) }}
                </flux:subheading>
            </div>

            <form wire:submit="createWebsite" class="flex flex-col gap-6">
                <div role="radiogroup" aria-label="{{ __('Website look') }}" class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    @foreach ($this->looks as $option)
                        @php($selected = $look === $option['value'])
                        <button
                            type="button"
                            role="radio"
                            aria-checked="{{ $selected ? 'true' : 'false' }}"
                            wire:click="$set('look', @js($option['value']))"
                            wire:key="create-look-{{ $option['value'] }}"
                            @class([
                                'flex cursor-pointer flex-col gap-3 rounded-xl border bg-white p-3 text-start transition-colors hover:bg-zinc-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-zinc-400 dark:bg-zinc-900 dark:hover:bg-zinc-800',
                                'border-zinc-900 ring-1 ring-zinc-900 dark:border-white dark:ring-white' => $selected,
                                'border-zinc-200 dark:border-zinc-700' => ! $selected,
                            ])
                            data-test="website-look-option"
                        >
                            @include('partials.website-look-preview', ['option' => $option])
                            <span class="flex items-center justify-between gap-2">
                                <span class="font-medium">{{ $option['label'] }}</span>
                                @if ($selected)
                                    <flux:icon name="check" variant="mini" />
                                @endif
                            </span>
                            <flux:text>{{ $option['description'] }}</flux:text>
                            @include('partials.website-look-meta', ['option' => $option])
                        </button>
                    @endforeach
                </div>

                <flux:error name="look" />

                <div>
                    <flux:button variant="primary" type="submit" icon="globe-alt" data-test="create-website-button">
                        {{ __('Create website') }}
                    </flux:button>
                </div>
            </form>
        </section>
    @else
        <header class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div class="flex min-w-0 flex-col gap-2">
                <div class="flex flex-wrap items-center gap-2">
                    <flux:heading size="xl" level="1">{{ $this->website['name'] }}</flux:heading>
                    <flux:badge :color="$this->website['isLive'] ? 'green' : 'zinc'" size="sm">
                        {{ $this->website['statusLabel'] }}
                    </flux:badge>
                </div>

                @if ($this->website['isLive'])
                    <flux:link :href="$this->website['url']" target="_blank" variant="subtle" class="inline-flex items-center gap-1 text-sm break-all">
                        {{ $this->website['url'] }}
                        <flux:icon name="arrow-top-right-on-square" variant="micro" />
                    </flux:link>
                @else
                    <flux:text>{{ __("Visitors can't see this website until you put it online.") }}</flux:text>
                @endif
            </div>

            <div class="flex flex-wrap gap-2">
                <flux:button wire:click="setLive(@js(! $this->website['isLive']))" data-test="website-status-button">
                    {{ $this->website['isLive'] ? __('Take offline') : __('Put online') }}
                </flux:button>

                @if ($this->website['editUrl'])
                    <flux:button variant="primary" icon="pencil-square" :href="$this->website['editUrl']">
                        {{ __('Open editor') }}
                    </flux:button>
                @endif
            </div>
        </header>

        @if ($this->website['pendingChanges'] > 0)
            <flux:callout variant="warning" icon="exclamation-circle" data-test="website-pending-changes">
                <flux:callout.text>
                    {{ trans_choice('{1} One page has saved changes that visitors don’t see yet.|[2,*] :count pages have saved changes that visitors don’t see yet.', $this->website['pendingChanges']) }}
                    {{ __('Open the page in the editor and click Publish.') }}
                </flux:callout.text>
            </flux:callout>
        @endif

        <div class="grid gap-8 lg:grid-cols-[minmax(0,1fr)_320px]">
            <section class="flex flex-col gap-3">
                <div>
                    <flux:heading>{{ __('Pages') }}</flux:heading>
                    <flux:subheading>{{ __('Add, rename or delete pages from the page menu in the editor.') }}</flux:subheading>
                </div>

                <div class="divide-y divide-zinc-200 rounded-xl border border-zinc-200 bg-white dark:divide-zinc-700 dark:border-zinc-700 dark:bg-zinc-900">
                    @foreach ($this->website['pages'] as $page)
                        <div class="flex flex-col gap-3 p-4 sm:flex-row sm:items-center sm:justify-between" wire:key="page-{{ $page['id'] }}" data-test="website-page-row">
                            <div class="flex min-w-0 flex-col gap-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    @if ($page['isHomepage'])
                                        <flux:icon name="home" variant="micro" class="text-zinc-500" aria-label="{{ __('Homepage') }}" />
                                    @endif
                                    <span class="truncate font-medium">{{ $page['name'] }}</span>
                                    @unless ($page['isPublished'])
                                        <flux:badge color="zinc" size="sm">{{ __('Draft') }}</flux:badge>
                                    @endunless
                                    @if ($page['hasUnpublishedChanges'])
                                        <flux:badge color="amber" size="sm">{{ __('Unpublished changes') }}</flux:badge>
                                    @endif
                                </div>
                                <flux:text class="text-sm">
                                    {{ $page['path'] }}
                                    @if ($page['updatedAt'])
                                        &middot; {{ __('edited :time', ['time' => $page['updatedAt']]) }}
                                    @endif
                                </flux:text>
                            </div>

                            <div class="flex shrink-0 gap-2">
                                @if ($page['url'])
                                    <flux:button variant="ghost" size="sm" icon="arrow-top-right-on-square" :href="$page['url']" target="_blank" :aria-label="__('View :page', ['page' => $page['name']])">
                                        {{ __('View') }}
                                    </flux:button>
                                @endif
                                @if ($page['editUrl'])
                                    <flux:button variant="outline" size="sm" icon="pencil-square" :href="$page['editUrl']" :aria-label="__('Edit :page', ['page' => $page['name']])" data-test="website-page-edit">
                                        {{ __('Edit') }}
                                    </flux:button>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>

            <aside class="flex flex-col gap-4">
                <flux:card class="flex flex-col gap-3">
                    <div class="flex items-center gap-2">
                        <flux:icon name="inbox" variant="mini" class="text-zinc-500" />
                        <flux:heading>{{ __('Inbox') }}</flux:heading>
                        @if ($this->website['unreadSubmissions'] > 0)
                            <flux:badge color="blue" size="sm">{{ __(':count new', ['count' => $this->website['unreadSubmissions']]) }}</flux:badge>
                        @endif
                    </div>

                    @forelse ($this->website['latestSubmissions'] as $submission)
                        <div class="flex flex-col gap-0.5 text-sm" wire:key="submission-{{ $submission['id'] }}">
                            <span class="flex items-center gap-2">
                                @unless ($submission['isRead'])
                                    <span class="size-1.5 shrink-0 rounded-full bg-blue-500" aria-label="{{ __('Unread') }}"></span>
                                @endunless
                                <span class="truncate font-medium">{{ $submission['sender'] ?: $submission['typeLabel'] }}</span>
                                <span class="ms-auto shrink-0 text-xs text-zinc-500">{{ $submission['receivedAt'] }}</span>
                            </span>
                            @if ($submission['excerpt'])
                                <span class="line-clamp-2 text-zinc-500 dark:text-zinc-400">{{ $submission['excerpt'] }}</span>
                            @endif
                        </div>
                    @empty
                        <flux:text>{{ __('Messages from your contact form show up here.') }}</flux:text>
                    @endforelse

                    <div>
                        <flux:button variant="outline" size="sm" :href="route('website.inbox')" wire:navigate>
                            {{ __('Open inbox') }}
                        </flux:button>
                    </div>
                </flux:card>

                <flux:card class="flex flex-col gap-3">
                    <div class="flex items-center gap-2">
                        <flux:icon name="rectangle-group" variant="mini" class="text-zinc-500" />
                        <flux:heading>{{ __('Shared areas') }}</flux:heading>
                    </div>
                    <flux:text>{{ __('Shown on every page: navigation, logo and footer links.') }}</flux:text>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($this->website['regions'] as $region)
                            <flux:button variant="outline" size="sm" :href="$region['editUrl']">
                                {{ $region['name'] }}
                            </flux:button>
                        @endforeach
                    </div>
                </flux:card>
            </aside>
        </div>

        <section class="flex flex-col gap-4">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <flux:heading>{{ __('Look') }}</flux:heading>
                    <flux:subheading>{{ __('Colors, fonts and button shapes. Switching keeps your pages and words.') }}</flux:subheading>
                </div>
                <div class="flex flex-wrap gap-2">
                    @if ($this->website['canUndoLook'])
                        <flux:button size="sm" icon="arrow-uturn-left" wire:click="undoLook" data-test="website-look-undo">
                            {{ $this->website['undoLookLabel'] ? __('Undo switch to :look', ['look' => $this->website['undoLookLabel']]) : __('Undo last change') }}
                        </flux:button>
                    @endif
                    @if ($this->website['themesUrl'])
                        <flux:button variant="ghost" size="sm" icon="swatch" :href="$this->website['themesUrl']" data-test="website-look-themes">
                            {{ __('Browse themes in the editor') }}
                        </flux:button>
                    @endif
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                @foreach ($this->looks as $option)
                    @php($current = $this->website['look'] === $option['value'])
                    <div
                        wire:key="look-{{ $option['value'] }}"
                        @class([
                            'flex flex-col gap-3 rounded-xl border bg-white p-3 dark:bg-zinc-900',
                            'border-zinc-900 ring-1 ring-zinc-900 dark:border-white dark:ring-white' => $current,
                            'border-zinc-200 dark:border-zinc-700' => ! $current,
                        ])
                    >
                        @include('partials.website-look-preview', ['option' => $option])
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-medium">{{ $option['label'] }}</span>
                            @if ($current)
                                <flux:badge size="sm" icon="check">{{ __('Current') }}</flux:badge>
                            @endif
                        </div>
                        <flux:text>{{ $option['description'] }}</flux:text>
                        @include('partials.website-look-meta', ['option' => $option])
                        <div class="mt-auto flex flex-col gap-1">
                            @unless ($current)
                                <flux:button size="sm" class="w-full" wire:click="changeLook(@js($option['value']))" data-test="website-look-apply">
                                    {{ __('Use this look') }}
                                </flux:button>
                            @endunless
                            @if ($this->website['lookPreviewUrls'][$option['value']] ?? null)
                                <flux:button variant="ghost" size="sm" icon="eye" class="w-full" :href="$this->website['lookPreviewUrls'][$option['value']]" :aria-label="__('Preview with its pages: :look', ['look' => $option['label']])" data-test="website-look-preview">
                                    {{ __('Preview with its pages') }}
                                </flux:button>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <flux:text>
                <strong class="font-medium text-zinc-800 dark:text-white">{{ __('Use this look') }}</strong>
                {{ __('restyles the pages you have and keeps every word.') }}
                <strong class="font-medium text-zinc-800 dark:text-white">{{ __('Preview with its pages') }}</strong>
                {{ __('opens the editor on the full theme, sample pages included, and changes nothing until you apply it there.') }}
            </flux:text>

            @if ($this->website['look'] === null)
                <flux:text>{{ __('Your website has its own customized look. Picking one here replaces those colors and fonts, and you can undo it.') }}</flux:text>
            @endif
        </section>
    @endif
</div>
