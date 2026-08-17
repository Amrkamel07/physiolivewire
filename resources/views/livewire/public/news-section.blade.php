<section id="news" 
    :dir="lang === 'ar' ? 'rtl' : 'ltr'" 
    class="py-24 lg:py-32 bg-gradient-to-b from-slate-50 to-white dark:from-[#0a0f1a] dark:to-[#030712] relative overflow-hidden transition-all duration-500">
    
    <!-- Ambient Background -->
    <div class="absolute inset-0 bg-[url('data:image/svg+xml,...')] opacity-30 pointer-events-none"></div>
    <div class="absolute top-0 left-1/4 w-[500px] h-[500px] bg-blue-400/10 rounded-full blur-[120px] pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-6 lg:px-8 relative z-10">
        
        <!-- Header -->
        <div class="flex flex-col lg:flex-row lg:items-end justify-between mb-16 gap-8"
             :class="lang === 'ar' ? 'lg:text-right' : 'lg:text-left'">
            <div class="reveal">
                <div class="flex items-center gap-4 mb-6" :class="lang === 'ar' ? 'lg:justify-end' : 'lg:justify-start'">
                    <span class="h-px w-16 bg-gradient-to-r from-transparent to-blue-500"></span>
                    <span class="text-blue-600 dark:text-blue-400 font-semibold uppercase tracking-widest text-xs" 
                          x-text="lang === 'ar' ? 'المركز الإعلامي' : 'Media Center'"></span>
                </div>
                
                <h2 class="text-4xl lg:text-6xl font-bold text-slate-900 dark:text-white tracking-tight">
                    <span x-show="lang === 'ar'">آخر <span class="text-transparent bg-clip-text bg-gradient-to-l from-blue-600 to-cyan-500">الأخبار والتحديثات</span></span>
                    <span x-show="lang === 'en'">Latest <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-cyan-500">News & Updates</span></span>
                </h2>
            </div>
            
            <div class="max-w-md reveal delay-100">
                <p class="text-slate-600 dark:text-slate-400 text-lg leading-relaxed"
                   x-text="lang === 'ar' ? 'تابع أحدث الفيديوهات التعليمية والنصائح الطبية من مركز حبيب.' : 'Follow the latest educational videos and medical tips from Habeeb Center.'">
                </p>
            </div>
        </div>

        <!-- News Slider -->
        @if($newsItems->count())
            <div
                x-data="{
                    active: 0,
                    total: {{ $newsItems->count() }},
                    perView: window.innerWidth >= 1024 ? 2 : 1,
                    init() {
                        this.perView = window.innerWidth >= 1024 ? 2 : 1;
                        window.addEventListener('resize', () => {
                            this.perView = window.innerWidth >= 1024 ? 2 : 1;
                            this.active = Math.min(this.active, this.maxIndex());
                        });
                    },
                    maxIndex() {
                        return Math.max(this.total - this.perView, 0);
                    },
                    next() {
                        this.active = this.active >= this.maxIndex() ? 0 : this.active + 1;
                    },
                    prev() {
                        this.active = this.active <= 0 ? this.maxIndex() : this.active - 1;
                    },
                    go(index) {
                        this.active = Math.min(index, this.maxIndex());
                    }
                }"
                class="relative"
                dir="ltr">

                <div class="mb-6 flex items-center justify-between gap-4">
                    <div class="flex items-center gap-2">
                        <template x-for="index in (maxIndex() + 1)" :key="index">
                            <button type="button"
                                @click="go(index - 1)"
                                class="h-2.5 rounded-full transition-all duration-300"
                                :class="active === index - 1 ? 'w-8 bg-blue-600 dark:bg-sky-400' : 'w-2.5 bg-slate-300 hover:bg-slate-400 dark:bg-slate-700 dark:hover:bg-slate-500'"
                                :aria-label="`Go to news slide ${index}`">
                            </button>
                        </template>
                    </div>

                    <div class="flex items-center gap-3">
                        <button type="button"
                            @click="prev()"
                            class="inline-flex h-11 w-11 items-center justify-center rounded-2xl border border-slate-200 bg-white text-slate-700 shadow-sm transition hover:-translate-y-0.5 hover:border-blue-600 hover:bg-blue-950 hover:text-white dark:border-white/10 dark:bg-white/[0.04] dark:text-slate-200 dark:hover:border-sky-400 dark:hover:bg-sky-400 dark:hover:text-slate-950"
                            aria-label="Previous news">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M15 19l-7-7 7-7" />
                            </svg>
                        </button>
                        <button type="button"
                            @click="next()"
                            class="inline-flex h-11 w-11 items-center justify-center rounded-2xl border border-slate-200 bg-white text-slate-700 shadow-sm transition hover:-translate-y-0.5 hover:border-blue-600 hover:bg-blue-950 hover:text-white dark:border-white/10 dark:bg-white/[0.04] dark:text-slate-200 dark:hover:border-sky-400 dark:hover:bg-sky-400 dark:hover:text-slate-950"
                            aria-label="Next news">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 5l7 7-7 7" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="overflow-hidden rounded-[1.75rem]">
                    <div class="flex transition-transform duration-500 ease-out"
                        :style="`transform: translateX(-${active * (100 / perView)}%)`">
            @foreach($newsItems as $news)
                        <div class="shrink-0 basis-full px-1.5 lg:basis-1/2 lg:px-3">
                <article class="reveal group h-full bg-white dark:bg-white/[0.02] backdrop-blur-md border border-slate-200/50 dark:border-white/5 rounded-2xl overflow-hidden shadow-sm hover:shadow-2xl transition-all duration-500">
                    
                    <div class="relative aspect-video overflow-hidden bg-black" dir="ltr">
                        @if($news->type === 'youtube')
                            @php $videoId = Str::afterLast($news->video_url, '/'); @endphp
                            <div x-data="{ playing: false }" class="w-full h-full">
                                <template x-if="!playing">
                                    <div @click="playing = true" class="relative w-full h-full cursor-pointer">
                                        <img src="https://i.ytimg.com/vi/{{ $videoId }}/maxresdefault.jpg" class="w-full h-full object-cover">
                                        <div class="absolute inset-0 flex items-center justify-center bg-black/20 group-hover:bg-black/40 transition-all">
                                            <div class="w-16 h-16 rounded-full bg-blue-600 flex items-center justify-center shadow-xl group-hover:scale-110 transition-transform">
                                                <svg class="w-8 h-8 text-white ml-1" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                            </div>
                                        </div>
                                    </div>
                                </template>
                                <template x-if="playing">
                                    <iframe class="w-full h-full" src="{{ $news->video_url }}?autoplay=1" frameborder="0" allow="autoplay; encrypted-media" allowfullscreen></iframe>
                                </template>
                            </div>
                        @else
                            <!-- Facebook Fix: Using plugins/video.php with encoded URL -->
                            <iframe 
                                src="https://www.facebook.com/plugins/video.php?href={{ urlencode($news->video_url) }}&show_text=0&width=560" 
                                class="w-full h-full" 
                                style="border:none;overflow:hidden" 
                                scrolling="no" 
                                frameborder="0" 
                                allowfullscreen="true" 
                                allow="autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share">
                            </iframe>
                        @endif
                    </div>

                    <div class="p-6 lg:p-8" :class="lang === 'ar' ? 'text-right' : 'text-left'">
                        <div class="flex items-center gap-3 mb-4" :class="lang === 'ar' ? 'flex-row-reverse' : ''">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-blue-100 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400">
                                {{ $news->type }}
                            </span>
                            <span class="text-slate-300 dark:text-slate-700">•</span>
                            <time class="text-xs text-slate-500 dark:text-slate-400">{{ $news->created_at->format('M d, Y') }}</time>
                        </div>
                        
                        <h3 class="text-xl font-bold text-slate-900 dark:text-white leading-snug group-hover:text-blue-600 transition-colors">
                            {{ $news->title }}
                        </h3>
                    </div>
                </article>
                        </div>
            @endforeach
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>
