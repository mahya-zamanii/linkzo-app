<div class="container-fluid py-4">
    @foreach(collect($profile->settings->content_blocks ?? [])->sortBy('sort_order') as $block)
        @if($block['visible'] ?? true)
            @switch($block['type'])
                @case('avatar')
                    @if($profile->avatar)
                        <div class="text-center mb-5">
                            <img src="{{ asset('assets/images/bio/' . $profile->avatar) }}"
                                 alt="{{ $profile->title ?? 'آواتار' }}"
                                 class="avatar rounded-circle shadow"
                                 style="width: 140px; height: 140px; object-fit: cover;">
                        </div>
                    @endif
                    @break

                @case('title')
                    <h1 class="text-center mb-4 fw-bold">{{ $profile->title }}</h1>
                    @break

                @case('phone')
                    @if($profile->phone)
                        <div class="text-center mb-4 phone-block">
                            <a href="tel:{{ $profile->phone }}"
                               class="d-inline-flex align-items-center gap-2 text-decoration-none"
                               style="font-size: 1.25rem; font-weight: 500; color: var(--primary); direction: ltr;">
                                <span>📞</span>
                                <span>{{ $profile->phone }}</span>
                            </a>
                        </div>
                    @endif
                    @break

                @case('description')
                    @if($profile->description)
                        <p class="text-center lead mb-5">{{ $profile->description }}</p>
                    @endif
                    @break

                @case('social_links')
                    @if($profile->links->where('is_active', 1)->isNotEmpty())
                        <div class="links d-grid gap-3 mx-auto" style="max-width: 400px;">
                            @foreach($profile->links->where('is_active', 1)->sortBy('sort_order') as $link)
                                ...
                            @endforeach
                        </div>
                    @else
                        <p class="text-center text-muted py-4">هیچ لینک فعالی وجود ندارد</p>
                    @endif
                    @break

                @default
                    <!-- بلاک‌های آینده -->
            @endswitch
        @endif
    @endforeach

    @if(empty($profile->settings->content_blocks ?? []))
        <p class="text-center text-muted py-5">هنوز چیدمانی تنظیم نشده است</p>
    @endif
</div>
