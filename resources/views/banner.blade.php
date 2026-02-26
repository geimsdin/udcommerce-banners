@if(!empty($banners))
    <div 
        class="banner-group relative overflow-hidden {{ $class ?? '' }}" 
        data-banner-group="{{ $groupSlug }}"
        x-data="{
            activeSlide: 0,
            totalSlides: {{ count($banners) }},
            autoplayInterval: null,
            next() {
                this.activeSlide = (this.activeSlide + 1) % this.totalSlides;
            },
            prev() {
                this.activeSlide = (this.activeSlide - 1 + this.totalSlides) % this.totalSlides;
            },
            startAutoplay() {
                this.autoplayInterval = setInterval(() => this.next(), 5000);
            },
            stopAutoplay() {
                clearInterval(this.autoplayInterval);
            }
        }"
        x-init="totalSlides > 1 && startAutoplay()"
        @mouseenter="stopAutoplay()"
        @mouseleave="totalSlides > 1 && startAutoplay()"
    >
        {{-- Slides Container --}}
        <div class="relative w-full aspect-[16/9] md:aspect-[3/1] overflow-hidden">
            <div 
                class="flex h-full transition-transform duration-500 ease-in-out"
                :style="'transform: translateX(-' + (activeSlide * 100) + '%)'"
            >
                @foreach($banners as $index => $banner)
                    <div class="w-full h-full flex-shrink-0 relative">
                        {{-- Image --}}
                        @if($banner['link_url'])
                            <a href="{{ $banner['link_url'] }}" class="block w-full h-full" title="{{ $banner['alt_text'] ?? $banner['title'] ?? '' }}">
                        @endif

                        @if(isset($banner['image']))
                            @if(str_starts_with($banner['image'], 'http'))
                                <img src="{{ $banner['image'] }}" alt="{{ $banner['alt_text'] ?? $banner['title'] ?? '' }}" class="w-full h-full object-cover">
                            @else
                                <img src="{{ Storage::url($banner['image']) }}" alt="{{ $banner['alt_text'] ?? $banner['title'] ?? '' }}" class="w-full h-full object-cover">
                            @endif
                        @endif

                        @if($banner['link_url'])
                            </a>
                        @endif

                        {{-- Content Overlay --}}
                        @if($banner['title'] || $banner['description'] || $banner['button_text'])
                            <div class="absolute bottom-0 left-0 right-0 p-6 md:p-10 bg-gradient-to-t from-black/80 via-black/40 to-transparent text-white">
                                @if($banner['title'])
                                    <h3 class="text-xl md:text-3xl font-bold mb-2">{{ $banner['title'] }}</h3>
                                @endif

                                @if($banner['description'])
                                    <p class="text-sm md:text-base opacity-90 mb-4 line-clamp-2 max-w-2xl">{{ $banner['description'] }}</p>
                                @endif

                                @if($banner['button_text'] && $banner['link_url'])
                                    <a href="{{ $banner['link_url'] }}" class="inline-block px-5 py-2.5 bg-white text-black text-sm font-medium rounded hover:bg-zinc-200 transition-colors">
                                        {{ $banner['button_text'] }}
                                    </a>
                                @endif
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Controls (only if more than 1 slide) --}}
        @if(count($banners) > 1)
            {{-- Prev/Next Buttons --}}
            <button 
                @click="prev()" 
                class="absolute left-4 top-1/2 -translate-y-1/2 p-2 rounded-full bg-black/30 text-white hover:bg-black/50 transition-colors focus:outline-none z-10"
                aria-label="Previous slide"
            >
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
            </button>
            <button 
                @click="next()" 
                class="absolute right-4 top-1/2 -translate-y-1/2 p-2 rounded-full bg-black/30 text-white hover:bg-black/50 transition-colors focus:outline-none z-10"
                aria-label="Next slide"
            >
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </button>

            {{-- Dots --}}
            <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex gap-2 z-10 w-full justify-center">
                @foreach($banners as $index => $banner)
                    <button 
                        @click="activeSlide = {{ $index }}" 
                        class="h-2 rounded-full transition-all duration-300 shadow-sm"
                        :class="activeSlide === {{ $index }} ? 'bg-white w-8' : 'bg-white/50 hover:bg-white/80 w-2'"
                        aria-label="Go to slide {{ $index + 1 }}"
                    ></button>
                @endforeach
            </div>
        @endif
    </div>
@endif
