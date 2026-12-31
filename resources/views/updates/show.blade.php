<x-aura::layout.app>
    @section('title', $update->title)

    {{-- A standard Aura page: breadcrumb, H1, full content width; the article is an .aura-card. --}}
    <div>
        <div class="mb-6">
            <x-aura::breadcrumbs>
                <x-aura::breadcrumbs.li :href="route('aura.dashboard')" title="" icon="dashboard" iconClass="text-gray-500 w-6 h-6 mr-0" />
                <x-aura::breadcrumbs.li :href="route('aura.updates.index')" :title="__('System Updates')" />
                <x-aura::breadcrumbs.li :title="Str::limit($update->title, 60)" />
            </x-aura::breadcrumbs>
        </div>

        <div class="mb-6">
            <h1 class="mb-2 text-2xl font-semibold">{{ $update->title }}</h1>

            <div class="flex flex-wrap gap-x-2 items-center text-sm text-gray-500 dark:text-gray-400">
                <time datetime="{{ $update->published_at?->toIso8601String() }}">
                    {{ __('Published') }} {{ $update->published_at?->format('F j, Y') ?? $update->created_at->format('F j, Y') }}
                </time>
                @if($update->creator)
                    <span aria-hidden="true">•</span>
                    <span>{{ __('By') }} {{ $update->creator->name }}</span>
                @endif
            </div>
        </div>

        {{-- Article --}}
        <article class="aura-card">
            {{-- Header --}}
            <div class="flex flex-wrap gap-2 items-center pb-4 mb-4 border-b border-gray-200 dark:border-gray-700">
                @if($update->version)
                    <span class="px-2 py-0.5 text-xs font-semibold aura-radius-control aura-chip-primary">
                        v{{ $update->version }}
                    </span>
                @endif
                <span class="px-2 py-0.5 text-xs font-medium rounded-full aura-chip">
                    {{ ucfirst($update->category) }}
                </span>
                @if($update->is_pinned)
                    <span class="inline-flex items-center px-2 py-0.5 text-xs font-medium aura-radius-control aura-chip">
                        <svg class="w-3 h-3 mr-1 text-yellow-500" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                        </svg>
                        {{ __('Pinned') }}
                    </span>
                @endif

                {{-- Tags --}}
                @if(!empty($update->tags) && is_array($update->tags))
                    @foreach($update->tags as $tag)
                        <span class="px-2 py-0.5 text-xs aura-radius-control aura-chip">
                            #{{ $tag }}
                        </span>
                    @endforeach
                @endif
            </div>

            {{-- Content --}}
            <div class="prose max-w-none aura-update-body">
                {!! Str::markdown($update->body) !!}
            </div>
        </article>

        {{--
            Dark mode for the article body. Neither Aura's nor the host's prebuilt CSS contains
            dark:prose-invert, so map the prose colours onto the invert values .prose already defines.
        --}}
        <style>
            .dark .aura-update-body {
                --tw-prose-body: var(--tw-prose-invert-body);
                --tw-prose-headings: var(--tw-prose-invert-headings);
                --tw-prose-lead: var(--tw-prose-invert-lead);
                --tw-prose-links: var(--tw-prose-invert-links);
                --tw-prose-bold: var(--tw-prose-invert-bold);
                --tw-prose-counters: var(--tw-prose-invert-counters);
                --tw-prose-bullets: var(--tw-prose-invert-bullets);
                --tw-prose-hr: var(--tw-prose-invert-hr);
                --tw-prose-quotes: var(--tw-prose-invert-quotes);
                --tw-prose-quote-borders: var(--tw-prose-invert-quote-borders);
                --tw-prose-captions: var(--tw-prose-invert-captions);
                --tw-prose-kbd: var(--tw-prose-invert-kbd);
                --tw-prose-kbd-shadows: var(--tw-prose-invert-kbd-shadows);
                --tw-prose-code: var(--tw-prose-invert-code);
                --tw-prose-pre-code: var(--tw-prose-invert-pre-code);
                --tw-prose-pre-bg: var(--tw-prose-invert-pre-bg);
                --tw-prose-th-borders: var(--tw-prose-invert-th-borders);
                --tw-prose-td-borders: var(--tw-prose-invert-td-borders);
            }
        </style>

        {{-- Navigation --}}
        <div class="flex justify-between mt-6">
            @php
                $previousUpdate = \Aura\Notifications\Models\SystemUpdate::published()
                    ->where('published_at', '<', $update->published_at)
                    ->orderBy('published_at', 'desc')
                    ->first();

                $nextUpdate = \Aura\Notifications\Models\SystemUpdate::published()
                    ->where('published_at', '>', $update->published_at)
                    ->orderBy('published_at', 'asc')
                    ->first();
            @endphp

            <div>
                @if($previousUpdate)
                    <a href="{{ route('aura.updates.show', $previousUpdate->slug) }}" class="group flex items-center text-sm text-gray-500 dark:text-gray-400 hover:text-primary-600 dark:hover:text-primary-400">
                        <svg class="w-4 h-4 mr-2 transition-transform group-hover:-translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                        </svg>
                        <span>
                            <span class="block text-xs uppercase tracking-wider">{{ __('Previous') }}</span>
                            <span class="block font-medium text-gray-900 dark:text-white">{{ Str::limit($previousUpdate->title, 30) }}</span>
                        </span>
                    </a>
                @endif
            </div>

            <div class="text-right">
                @if($nextUpdate)
                    <a href="{{ route('aura.updates.show', $nextUpdate->slug) }}" class="group inline-flex items-center text-sm text-gray-500 dark:text-gray-400 hover:text-primary-600 dark:hover:text-primary-400">
                        <span>
                            <span class="block text-xs uppercase tracking-wider">{{ __('Next') }}</span>
                            <span class="block font-medium text-gray-900 dark:text-white">{{ Str::limit($nextUpdate->title, 30) }}</span>
                        </span>
                        <svg class="w-4 h-4 ml-2 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                @endif
            </div>
        </div>
    </div>
</x-aura::layout.app>
