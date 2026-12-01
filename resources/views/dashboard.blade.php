<x-layout title="Home - ReaderNews">
    <!-- Notifications -->
    @if(session('success'))
        <div class="fixed bottom-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50 animate-bounce">
            {{ session('success') }}
        </div>
    @endif
    
    @if($errors->any())
        <div class="fixed bottom-4 right-4 bg-red-500 text-white px-6 py-3 rounded-lg shadow-lg z-50">
             {{ $errors->first() }}
        </div>
    @endif

    <x-slot name="contextActions">
        @if(isset($feed))
            <form action="{{ route('feeds.mark-all-read', $feed) }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="cursor-pointer bg-white dark:bg-surface-800 border border-surface-200 dark:border-surface-700 text-surface-700 dark:text-surface-200 hover:text-orange-600 dark:hover:text-orange-400 p-1.5 rounded-lg transition-all flex items-center justify-center"
                        title="{{ isset($nextFeed) ? 'Mark all as read and go to next feed' : 'Mark all as read' }}"
                        aria-label="{{ isset($nextFeed) ? 'Mark all as read and go to next feed' : 'Mark all as read' }}">
                    {{-- Inline broom: Ionicons has no broom glyph --}}
                    <svg data-icon="broom" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M20 4l-7 7" />
                        <path d="M10.5 8.5l5 5-4.5 7.5L3 13z" />
                        <path d="M6.5 15.5l2.5-2M9 18l2.5-2.5" />
                    </svg>
                </button>
            </form>

            <form action="{{ route('feeds.clear', $feed) }}" method="POST" class="inline" onsubmit="return confirm('¿Vaciar permanentemente este feed? (Se conservarán guardados y favoritos)');">
                @csrf
                <button type="submit" class="cursor-pointer border border-red-200 dark:border-red-900/30 text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/10 p-1.5 rounded-lg transition-all flex items-center justify-center" title="Vaciar Feed" aria-label="Vaciar Feed">
                    <ion-icon name="trash-outline" class="text-xl" aria-hidden="true"></ion-icon>
                </button>
            </form>

            @if(isset($nextFeed))
                <a href="{{ route('feed.show', $nextFeed) }}" 
                   title="Skip to next: {{ $nextFeed->name }}"
                   class="cursor-pointer bg-white dark:bg-surface-800 border border-surface-200 dark:border-surface-700 text-surface-400 hover:text-primary-600 dark:hover:text-primary-400 p-1.5 rounded-lg transition-all flex items-center justify-center">
                    <ion-icon name="chevron-forward-outline" class="text-xl"></ion-icon>
                </a>
            @endif
        @elseif(isset($folder))
            <form action="{{ route('folders.mark-all-read', $folder) }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="cursor-pointer bg-white dark:bg-surface-800 border border-surface-200 dark:border-surface-700 text-surface-700 dark:text-surface-200 hover:text-orange-600 dark:hover:text-orange-400 px-3 py-1.5 rounded-lg text-sm font-medium flex items-center gap-2 transition-all">
                    <ion-icon name="checkmark-done-outline"></ion-icon>
                    <span class="hidden lg:inline">Mark All Read</span>
                    <span class="lg:hidden">Mark Read</span>
                </button>
            </form>

            <form action="{{ route('folders.clear', $folder) }}" method="POST" class="inline" onsubmit="return confirm('¿Vaciar permanentemente esta carpeta? (Se conservarán guardados y favoritos)');">
                @csrf
                <button type="submit" class="cursor-pointer border border-red-200 dark:border-red-900/30 text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/10 px-3 py-1.5 rounded-lg text-sm font-medium flex items-center gap-2 transition-all" title="Vaciar Carpeta">
                    <ion-icon name="trash-outline"></ion-icon>
                    <span class="hidden lg:inline">Vaciar Todo</span>
                    <span class="lg:hidden">Vaciar</span>
                </button>
            </form>
        @elseif(($context['source'] ?? '') === 'saved')
            <form action="{{ route('articles.unsave-all') }}" method="POST" class="inline" onsubmit="return confirm('¿Quitar TODOS los artículos de Guardados?');">
                @csrf
                <button type="submit" class="cursor-pointer border border-red-200 dark:border-red-900/30 text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/10 px-3 py-1.5 rounded-lg text-sm font-medium flex items-center gap-2 transition-all" title="Quitar todos de Guardados">
                    <ion-icon name="trash-outline"></ion-icon>
                    <span class="hidden lg:inline">Vaciar Guardados</span>
                    <span class="lg:hidden">Vaciar</span>
                </button>
            </form>
        @elseif(empty($context['source']) || ($context['source'] ?? '') === 'dashboard')
            <form action="{{ route('articles.mark-all-read-global') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="cursor-pointer bg-white dark:bg-surface-800 border border-surface-200 dark:border-surface-700 text-surface-700 dark:text-surface-200 hover:text-orange-600 dark:hover:text-orange-400 px-3 py-1.5 rounded-lg text-sm font-medium flex items-center gap-2 transition-all">
                    <ion-icon name="checkmark-done-outline"></ion-icon>
                    <span class="hidden lg:inline">Mark All Read</span>
                    <span class="lg:hidden">Mark Read</span>
                </button>
            </form>
        @endif
        <button @click="openAddModal = true" class="cursor-pointer bg-primary-600 hover:bg-primary-700 text-white px-3 py-1.5 rounded-lg text-sm font-bold shadow-lg shadow-primary-500/30 flex items-center gap-2 transition-all" title="Add Source">
            <ion-icon name="add-outline"></ion-icon>
            <span>+</span>
        </button>
    </x-slot>

    <div>
        <div class="mb-8 flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold font-serif text-surface-900 dark:text-white mb-1">{{ $pageTitle ?? "Today's Briefing" }}</h1>
                <p class="text-surface-500 font-medium">{{ \Carbon\Carbon::now()->toFormattedDateString() }}</p>
            </div>
        </div>
    </div>

    <!-- Bulk Actions & Grid Wrapper -->
    <div x-data="{ 
        selected: [],
        showAiModal: false,
        
        // Article Modal State
        showArticleModal: false,
        activeArticle: null,
        articleContent: '',
        loadingArticle: false,

        openArticle(article) {
            this.activeArticle = article;
            this.showArticleModal = true;
            this.loadingArticle = true;
            this.articleContent = '';
            
            // Focus for keyboard scrolling
             this.$nextTick(() => {
                if (this.$refs.modalContent) this.$refs.modalContent.focus(); 
            });

            // Mark as read immediately when opening
            fetch('/articles/' + article.id + '/mark-read', { 
                method: 'POST', 
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' } 
            });

            // Fetch content
            fetch('/articles/' + article.id + '/fetch-modal-content')
                .then(r => r.text())
                .then(html => {
                    this.articleContent = html;
                    this.loadingArticle = false;
                     this.$nextTick(() => {
                        if (this.$refs.modalContent) this.$refs.modalContent.focus(); 
                    });
                })
                .catch(() => {
                   this.articleContent = '<p class=\'text-red-500\'>Error loading content.</p>';
                   this.loadingArticle = false;
                });
        },
        toggleSelection(id) {
            if (this.selected.includes(id)) {
                this.selected = this.selected.filter(i => i !== id);
            } else {
                this.selected.push(id.toString());
            }
        },
        bulkUnsave() {
            if(!confirm('¿Quitar los artículos seleccionados de Guardados?')) return;
            
            fetch('{{ route('articles.bulk-unsave') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ ids: this.selected })
            })
            .then(r => r.json())
            .then(data => {
                if(data.success) {
                    window.location.reload();
                }
            });
        },
        hasSelection() { return this.selected.length > 0; }
    }">
    
        <!-- Featured / Masonry Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 mb-20">
            
            @forelse($articles as $article)
            @php
                $userPivot = $article->users->first()?->pivot;
                $isSaved = $userPivot->is_saved ?? false;
                $isRead = $userPivot->is_read ?? false;
                $latestPublication = $article->wordpressPublications->first();
                $pubStatus = $latestPublication?->status?->value;
                $pubError = $latestPublication?->error_message;
                $pubSiteName = $latestPublication?->wordPressSite?->name ?? '';
            @endphp
            <article
                x-data="{
                    saved: {{ $isSaved ? 'true' : 'false' }},
                    read: {{ $isRead ? 'true' : 'false' }},
                    allowDim: {{ (($context['source'] ?? '') !== 'saved' && (!isset($feed) || $feed->name !== 'Web Imports')) ? 'true' : 'false' }},
                    showWpModal: false,
                    wpLoading: false,
                    wpMessage: null,
                    wpMessageType: null,
                    wpStatus: {{ $pubStatus ? "'$pubStatus'" : 'null' }},
                    wpSiteName: '{{ addslashes($pubSiteName) }}',
                    toggleSaved() {
                        this.saved = !this.saved;
                        fetch('/articles/{{ $article->id }}/toggle-saved', {
                            method: 'POST',
                            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
                        });
                    },
                    markRead() {
                        this.read = true;
                        fetch('/articles/{{ $article->id }}/mark-read', {
                            method: 'POST',
                            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
                        });
                    },
                    publishToWP(siteId, siteName) {
                        this.wpLoading = true;
                        this.wpMessage = null;
                        fetch('/articles/{{ $article->id }}/publish-to-wordpress', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({ wordpress_site_id: siteId })
                        })
                        .then(async r => {
                            const data = await r.json();
                            if (r.status === 409) {
                                this.wpMessage = data.message || 'Already queued or processing';
                                this.wpMessageType = 'warning';
                            } else if (!r.ok) {
                                this.wpMessage = data.message || 'Error queuing article';
                                this.wpMessageType = 'error';
                            } else {
                                this.wpStatus = 'pending';
                                this.wpSiteName = siteName;
                                this.wpMessage = 'Queued for publishing to ' + siteName;
                                this.wpMessageType = 'success';
                                setTimeout(() => { this.showWpModal = false; }, 1500);
                            }
                        })
                        .catch(() => {
                            this.wpMessage = 'Network error. Try again.';
                            this.wpMessageType = 'error';
                        })
                        .finally(() => { this.wpLoading = false; });
                    }
                }"
                :class="{'opacity-60 grayscale': read && allowDim, 'ring-2 ring-primary-500 bg-primary-50 dark:bg-surface-800': selected.includes('{{ $article->id }}') || selected.includes({{ $article->id }})}"
                class="bg-white dark:bg-surface-900 rounded-xl shadow-sm border border-surface-200 dark:border-surface-800 overflow-hidden hover:shadow-lg hover:-translate-y-1 transition-all duration-300 group cursor-pointer h-full flex flex-col relative">
                
                <!-- Selection Checkbox -->
                <div class="absolute top-3 right-3 z-10">
                    <input type="checkbox" value="{{ $article->id }}" x-model="selected" @click.stop class="w-5 h-5 rounded border-surface-300 text-primary-600 focus:ring-primary-500 cursor-pointer">
                </div>

                @if($article->image_url)
                <div class="aspect-video bg-surface-200 dark:bg-surface-800 relative overflow-hidden">
                     <img src="{{ $article->image_url }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" :class="read ? 'grayscale' : ''" alt="Article">
                </div>
                @endif
                <div class="p-5 flex flex-col flex-1">
                    <div class="flex items-center gap-2 mb-3">
                        @if($article->feed->favicon)
                            <img src="{{ $article->feed->favicon }}" class="w-4 h-4 rounded-sm" alt="Favicon">
                        @endif
                        <span class="text-xs font-semibold text-primary-600 uppercase tracking-wider truncate max-w-[150px]">{{ $article->feed->name }}</span>
                        <span class="text-xs text-surface-400">• {{ $article->published_at?->diffForHumans() ?? 'Recently' }}</span>
                    </div>
                    <h2 class="text-xl font-bold font-serif mb-3 text-surface-900 dark:text-white leading-tight group-hover:text-primary-600 transition-colors">
                        <a href="#" @click.prevent="openArticle({{ $article }}); read=true">{{ $article->title }}</a>
                    </h2>
                    
                    <!-- Tags on Card -->
                    @php
                        $userTags = $article->tags->where('user_id', auth()->id());
                    @endphp
                    @if($userTags->count() > 0)
                    <div class="flex flex-wrap gap-1 mb-3">
                        @foreach($userTags as $tag)
                            <span class="px-1.5 py-0.5 bg-surface-100 dark:bg-surface-800 text-surface-600 dark:text-surface-400 text-[10px] rounded hover:bg-surface-200 dark:hover:bg-surface-700">
                                #{{ $tag->name }}
                            </span>
                        @endforeach
                    </div>
                    @endif

                    <p class="text-surface-500 text-sm line-clamp-3 mb-4 flex-1">
                        {{ Str::limit($article->summary, 150) }}
                    </p>
                    {{-- WordPress publication status badge --}}
                    @if($latestPublication)
                    <div class="mb-2 flex items-center gap-1.5">
                        @php
                            $badgeClasses = match($pubStatus) {
                                'pending'    => 'bg-surface-100 dark:bg-surface-700 text-surface-500 dark:text-surface-400',
                                'processing' => 'bg-amber-100 dark:bg-amber-900/30 text-amber-700 dark:text-amber-400',
                                'published'  => 'bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400',
                                'failed'     => 'bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-400',
                                default      => 'bg-surface-100 text-surface-500',
                            };
                            $badgeIcon = match($pubStatus) {
                                'pending'    => 'time-outline',
                                'processing' => 'sync-outline',
                                'published'  => 'cloud-done-outline',
                                'failed'     => 'cloud-offline-outline',
                                default      => 'ellipse-outline',
                            };
                        @endphp
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-semibold uppercase tracking-wide {{ $badgeClasses }}"
                              @if($pubStatus === 'failed' && $pubError) title="{{ $pubError }}" @endif>
                            <ion-icon name="{{ $badgeIcon }}" class="text-xs"></ion-icon>
                            WP: {{ ucfirst($pubStatus) }}
                        </span>
                        @if($pubStatus === 'failed' && $pubError)
                        <span class="text-[10px] text-red-500 dark:text-red-400 truncate max-w-[120px]" title="{{ $pubError }}">{{ Str::limit($pubError, 30) }}</span>
                        @endif
                    </div>
                    @endif

                    <div class="flex items-center justify-between pt-4 border-t border-surface-100 dark:border-surface-800">
                        <button @click.stop="toggleSaved()"
                                class="transition-colors"
                                :class="saved ? 'text-primary-600' : 'text-surface-400 hover:text-primary-600'"
                                title="Save">
                            <ion-icon :name="saved ? 'bookmark' : 'bookmark-outline'" class="text-xl"></ion-icon>
                        </button>

                        @if($wordPressSites->isNotEmpty())
                        <button @click.stop="showWpModal = true"
                                class="transition-colors"
                                :class="wpStatus === 'published' ? 'text-green-500' : (wpStatus ? 'text-amber-500' : 'text-surface-400 hover:text-primary-600')"
                                title="Publish to WordPress">
                            <ion-icon name="cloud-upload-outline" class="text-xl"></ion-icon>
                        </button>
                        @endif

                        @if($article->feed->user_id === auth()->id())
                        <form action="{{ route('articles.destroy', $article) }}" method="POST" class="inline-flex" onsubmit="return confirm('Delete this article?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" @click.stop class="text-surface-400 hover:text-red-500 transition-colors" title="Delete">
                                <ion-icon name="trash-outline" class="text-xl"></ion-icon>
                            </button>
                        </form>
                        @endif

                        <button @click.stop="markRead()"
                                class="transition-colors"
                                :class="read ? 'text-green-500' : 'text-surface-400 hover:text-green-500'"
                                title="Mark as Read">
                            <ion-icon :name="read ? 'checkmark-circle' : 'checkmark-circle-outline'" class="text-xl"></ion-icon>
                        </button>
                    </div>

                    {{-- WordPress site-picker modal (scoped to card x-data) --}}
                    @if($wordPressSites->isNotEmpty())
                    <div x-show="showWpModal"
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 scale-95"
                         x-transition:enter-end="opacity-100 scale-100"
                         x-transition:leave="transition ease-in duration-100"
                         x-transition:leave-start="opacity-100 scale-100"
                         x-transition:leave-end="opacity-0 scale-95"
                         class="fixed inset-0 z-50 flex items-center justify-center p-4"
                         style="display:none;"
                         @click.self="showWpModal = false"
                         @keydown.escape.window="showWpModal = false">
                        <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" @click="showWpModal = false"></div>
                        <div class="relative bg-white dark:bg-surface-900 rounded-xl shadow-2xl w-full max-w-sm overflow-hidden border border-surface-200 dark:border-surface-700" @click.stop>
                            {{-- Modal header --}}
                            <div class="p-4 border-b border-surface-200 dark:border-surface-700 flex justify-between items-center bg-surface-50 dark:bg-surface-950">
                                <h3 class="font-bold text-base dark:text-white flex items-center gap-2">
                                    <ion-icon name="cloud-upload-outline" class="text-primary-500"></ion-icon>
                                    Publish to WordPress
                                </h3>
                                <button @click="showWpModal = false" class="text-surface-400 hover:text-surface-600 dark:hover:text-surface-200">
                                    <ion-icon name="close" class="text-xl"></ion-icon>
                                </button>
                            </div>
                            {{-- Modal body --}}
                            <div class="p-4 space-y-2">
                                {{-- Feedback message --}}
                                <div x-show="wpMessage"
                                     x-transition
                                     class="px-3 py-2 rounded-lg text-sm font-medium"
                                     :class="{
                                         'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300': wpMessageType === 'success',
                                         'bg-amber-100 text-amber-800 dark:bg-amber-900/30 dark:text-amber-300': wpMessageType === 'warning',
                                         'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300': wpMessageType === 'error'
                                     }"
                                     style="display:none;">
                                    <span x-text="wpMessage"></span>
                                </div>
                                <p class="text-xs text-surface-500 dark:text-surface-400 mb-1">Select a site to queue this article for AI rewriting and publishing as a draft:</p>
                                @foreach($wordPressSites as $wpSite)
                                <button @click="publishToWP({{ $wpSite->id }}, '{{ addslashes($wpSite->name) }}')"
                                        :disabled="wpLoading"
                                        class="w-full flex items-center justify-between px-3 py-2.5 rounded-lg border border-surface-200 dark:border-surface-700 hover:border-primary-400 hover:bg-primary-50 dark:hover:bg-primary-900/20 transition-colors text-left group disabled:opacity-50 disabled:cursor-not-allowed">
                                    <div class="flex items-center gap-2">
                                        <ion-icon name="globe-outline" class="text-primary-500 text-base"></ion-icon>
                                        <div>
                                            <div class="text-sm font-medium text-surface-900 dark:text-white">{{ $wpSite->name }}</div>
                                            <div class="text-[10px] text-surface-400 truncate max-w-[160px]">{{ $wpSite->site_url }}</div>
                                        </div>
                                    </div>
                                    <div x-show="!wpLoading">
                                        <ion-icon name="arrow-forward-outline" class="text-surface-400 group-hover:text-primary-500 text-base transition-colors"></ion-icon>
                                    </div>
                                    <div x-show="wpLoading">
                                        <div class="animate-spin rounded-full h-4 w-4 border-2 border-surface-200 border-t-primary-500"></div>
                                    </div>
                                </button>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </article>
            @empty
            <div class="col-span-full py-12 flex flex-col items-center justify-center text-center">
                @if(isset($feeds) && $feeds->count() > 0)
                    <div class="w-16 h-16 bg-green-100 dark:bg-green-900/30 text-green-600 dark:text-green-400 rounded-full flex items-center justify-center mb-4">
                        <ion-icon name="checkmark-done-outline" class="text-3xl"></ion-icon>
                    </div>
                    <h3 class="text-lg font-medium text-surface-900 dark:text-white">All caught up!</h3>
                    <p class="text-surface-500 max-w-sm mx-auto mt-2">No unread articles in your feed.</p>
                @else
                    <div class="w-16 h-16 bg-surface-100 dark:bg-surface-800 rounded-full flex items-center justify-center mb-4 text-surface-400">
                        <ion-icon name="newspaper-outline" class="text-3xl"></ion-icon>
                    </div>
                    <h3 class="text-lg font-medium text-surface-900 dark:text-white">Your feed is empty</h3>
                    <p class="text-surface-500 max-w-sm mx-auto mt-2">Add your first source to start reading the latest news.</p>
                    <button @click="openAddModal = true" class="mt-6 text-primary-600 hover:text-primary-700 font-medium">Add a Source Now &rarr;</button>
                @endif
            </div>
            @endforelse
        </div>

        <!-- Bottom Actions (Mark All Read) -->
        @if($articles->count() > 0 && (isset($feed) || isset($folder)))
        <div class="mt-10 mb-20 flex justify-center">
            @if(isset($feed))
            <form action="{{ route('feeds.mark-all-read', $feed) }}" method="POST">
                @csrf
                <button type="submit" class="cursor-pointer group relative px-8 py-3 rounded-xl bg-white dark:bg-surface-800 border border-surface-200 dark:border-surface-700 text-surface-600 dark:text-surface-300 hover:text-green-600 dark:hover:text-green-400 hover:border-green-500 font-semibold shadow-sm hover:shadow-lg transition-all transform hover:-translate-y-0.5">
                    <span class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-surface-100 dark:bg-green-900/20 group-hover:bg-green-100 dark:group-hover:bg-green-900/40 flex items-center justify-center transition-colors">
                             <ion-icon name="checkmark-done-outline" class="text-xl"></ion-icon>
                        </div>
                        Mark All as Read
                    </span>
                </button>
            </form>
            @elseif(isset($folder))
            <form action="{{ route('folders.mark-all-read', $folder) }}" method="POST">
                @csrf
                <button type="submit" class="cursor-pointer group relative px-8 py-3 rounded-xl bg-white dark:bg-surface-800 border border-surface-200 dark:border-surface-700 text-surface-600 dark:text-surface-300 hover:text-green-600 dark:hover:text-green-400 hover:border-green-500 font-semibold shadow-sm hover:shadow-lg transition-all transform hover:-translate-y-0.5">
                     <span class="flex items-center gap-3">
                         <div class="w-8 h-8 rounded-full bg-surface-100 dark:bg-green-900/20 group-hover:bg-green-100 dark:group-hover:bg-green-900/40 flex items-center justify-center transition-colors">
                             <ion-icon name="checkmark-done-outline" class="text-xl"></ion-icon>
                        </div>
                        Mark All as Read
                    </span>
                </button>
            </form>
            @endif
        </div>
        @endif
        <!-- Floating Bulk Actions Bar -->
        <div x-show="hasSelection()" 
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="translate-y-full opacity-0"
             x-transition:enter-end="translate-y-0 opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="translate-y-0 opacity-100"
             x-transition:leave-end="translate-y-full opacity-0"
             class="fixed bottom-6 left-1/2 transform -translate-x-1/2 z-40 bg-white dark:bg-surface-800 border border-surface-200 dark:border-surface-700 shadow-2xl rounded-full px-6 py-3 flex items-center gap-4">
            
            <div class="font-bold text-surface-900 dark:text-white flex items-center gap-2 border-r border-surface-200 dark:border-surface-700 pr-4">
                <span class="bg-primary-600 text-white text-xs rounded-full w-6 h-6 flex items-center justify-center" x-text="selected.length"></span>
                Selected
            </div>

            <button @click="showAiModal = true" class="flex items-center gap-2 text-sm font-medium text-surface-700 dark:text-surface-200 hover:text-primary-600 dark:hover:text-primary-400 transition-colors">
                <ion-icon name="sparkles" class="text-yellow-500 text-lg"></ion-icon>
                AI Rewrite
            </button>
            
            @if(($context['source'] ?? '') === 'saved')
            <button @click="bulkUnsave()" class="flex items-center gap-2 text-sm font-medium text-red-500 hover:text-red-600 transition-colors border-l border-surface-200 dark:border-surface-700 pl-4">
                <ion-icon name="bookmark-outline" class="text-lg"></ion-icon>
                Quitar de Guardados
            </button>
            @endif
            
            <!-- Other bulk actions could go here (Mark Read, Delete, etc) -->
            
            <button @click="selected = []" class="ml-2 text-surface-400 hover:text-surface-600 dark:hover:text-surface-200">
                <ion-icon name="close-circle" class="text-xl"></ion-icon>
            </button>
        </div>

        <!-- Bulk AI Modal -->
        <div x-show="showAiModal" class="fixed inset-0 z-50 flex items-center justify-center p-4" style="display: none;" 
             x-data="{
                generating: false,
                prompts: [],
                 aiConfigs: [],
                 groupedConfigs: [],
                 selectedPrompt: 1,
                 selectedAiConfig: 'round-robin',
                customInstructions: '',
                result: '',
                init() {
                     // Fetch Prompts
                     fetch('{{ route('prompts.index') }}', { headers: { 'Accept': 'application/json' } })
                        .then(r => r.json())
                        .then(data => {
                            this.prompts = data;
                            if(data.length > 0) this.selectedPrompt = data[0].id;
                        });
                     
                      // Fetch AI Configs (active only, sorted by provider)
                      fetch('{{ route('ai-configs.index', ['sort' => 'provider', 'active_only' => 1]) }}', { headers: { 'Accept': 'application/json' } })
                         .then(r => r.json())
                         .then(data => {
                             this.aiConfigs = data;
                             const groups = {};
                             data.forEach(c => {
                                 const key = c.provider;
                                 if (!groups[key]) groups[key] = [];
                                 groups[key].push(c);
                             });
                             this.groupedConfigs = Object.keys(groups).sort().map(k => ({ provider: k, configs: groups[k] }));
                         });
                },
                generate() {
                    this.generating = true;
                    fetch('{{ route('ai.generate') }}', {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            article_id: selected, // Pass array
                            prompt_id: this.selectedPrompt,
                            ai_config_id: this.selectedAiConfig,
                            custom_instructions: this.customInstructions
                        })
                    })
                    .then(async r => {
                        const data = await r.json();
                        if (!r.ok) throw new Error(data.message || data.error || 'Server Error');
                        return data;
                    })
                    .then(data => {
                        this.generating = false;
                        if(data.success) {
                            this.result = data.content;
                        } else {
                            alert('Error: ' + (data.error || 'Unknown error'));
                        }
                    })
                    .catch(e => {
                        this.generating = false;
                        alert('System Error: ' + e.message);
                        console.error(e);
                    });
                }
             }">
             
            <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" @click="showAiModal = false"></div>
            <div class="relative bg-white dark:bg-surface-900 rounded-xl shadow-2xl w-full max-w-3xl max-h-[85vh] flex flex-col overflow-hidden border border-surface-200 dark:border-surface-700">
                <div class="p-4 border-b border-surface-200 dark:border-surface-700 flex justify-between items-center bg-surface-50 dark:bg-surface-950">
                    <h3 class="font-bold text-lg dark:text-white flex items-center gap-2">
                        <ion-icon name="sparkles" class="text-yellow-500"></ion-icon>
                        Multi-Article Writer
                    </h3>
                    <button @click="showAiModal = false" class="text-surface-400 hover:text-surface-600 dark:hover:text-surface-200">
                        <ion-icon name="close" class="text-xl"></ion-icon>
                    </button>
                </div>
                <!-- Modal Content (Reused Logic) -->
                <div class="p-6 overflow-y-auto flex-1 bg-white dark:bg-surface-900">
                    <div x-show="!result && !generating" class="text-center py-6">
                        <div class="w-16 h-16 bg-indigo-100 dark:bg-indigo-900/30 rounded-full flex items-center justify-center mx-auto mb-4">
                            <ion-icon name="documents-outline" class="text-3xl text-indigo-600 dark:text-indigo-400"></ion-icon>
                        </div>
                        <h4 class="text-xl font-bold text-surface-900 dark:text-white mb-2">Synthesize <span x-text="selected.length"></span> Articles</h4>
                        <p class="text-surface-600 dark:text-surface-400 mb-6 max-w-md mx-auto">Generate a combined summary, report, or analysis from your selected sources.</p>
                        
                        <!-- Options -->
                        <div class="max-w-sm mx-auto space-y-4 mb-6 text-left">
                            
                             <!-- AI Engine Selection -->
                             <div>
                                <label class="block text-xs font-bold uppercase text-surface-500 mb-1">AI Model Engine</label>
                                <select x-model="selectedAiConfig" class="w-full rounded-lg border-surface-200 dark:border-surface-700 dark:bg-surface-800 dark:text-white text-sm py-2">
                                    <option value="">System Default (Ollama)</option>
                                    <option value="round-robin">🔄 Round Robin (Free Tier)</option>
                                    <template x-for="group in groupedConfigs" :key="group.provider">
                                        <optgroup :label="group.provider.charAt(0).toUpperCase() + group.provider.slice(1)">
                                            <template x-for="c in group.configs" :key="c.id">
                                                <option :value="c.id" x-text="c.name"></option>
                                            </template>
                                        </optgroup>
                                    </template>
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-bold uppercase text-surface-500 mb-1">Select Prompt</label>
                                <select x-model="selectedPrompt" class="w-full rounded-lg border-surface-200 dark:border-surface-700 dark:bg-surface-800 dark:text-white text-sm py-2">
                                    <template x-for="p in prompts" :key="p.id">
                                        <option :value="p.id" x-text="p.name"></option>
                                    </template>
                                </select>
                            </div>
                            <div>
                                 <label class="block text-xs font-bold uppercase text-surface-500 mb-1">Extra Instructions (Optional)</label>
                                 <textarea x-model="customInstructions" placeholder="e.g. Find common patterns..." class="w-full rounded-lg border-surface-200 dark:border-surface-700 dark:bg-surface-800 dark:text-white text-sm p-2 h-20 placeholder-surface-400"></textarea>
                            </div>
                        </div>

                        <button @click="generate()" class="bg-primary-600 hover:bg-primary-700 text-white px-6 py-3 rounded-xl font-bold transition-all shadow-lg shadow-primary-500/30 hover:-translate-y-1">
                            Generate Synthesis
                        </button>
                    </div>
                    <div x-show="generating" class="flex flex-col items-center justify-center py-12">
                        <div class="animate-spin rounded-full h-12 w-12 border-4 border-surface-100 border-t-primary-600 mb-6"></div>
                        <p class="text-surface-900 dark:text-white font-medium animate-pulse">Running AI Agent...</p> 
                        <p class="text-sm text-surface-500 mt-2">Synthesizing multiple sources...</p>
                    </div>
                    <div x-show="result">
                        <div class="flex items-center justify-between mb-4">
                            <h4 class="text-xs font-bold uppercase tracking-wider text-surface-400">Generated Draft</h4>
                             <div class="flex gap-2">
                                <button @click="result = ''" class="text-xs font-medium text-surface-500 hover:text-surface-700 dark:hover:text-surface-300 px-3 py-1.5 rounded-lg flex items-center gap-2 transition-colors">
                                    <ion-icon name="refresh-outline"></ion-icon> Try Again
                                </button>
                                <button @click="navigator.clipboard.writeText(result); alert('Copied!')" class="text-xs font-medium bg-surface-100 dark:bg-surface-800 hover:bg-surface-200 dark:hover:bg-surface-700 text-surface-900 dark:text-white px-3 py-1.5 rounded-lg flex items-center gap-2 transition-colors">
                                    <ion-icon name="copy-outline"></ion-icon> Copy
                                </button>
                            </div>
                        </div>
                        <div class="bg-surface-50 dark:bg-surface-950 p-6 rounded-xl border border-surface-100 dark:border-surface-800 prose dark:prose-invert max-w-none whitespace-pre-wrap leading-relaxed shadow-inner" x-text="result"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Article Reading Modal -->
        <div x-show="showArticleModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6" style="display: none;" 
             @keydown.escape.window="showArticleModal = false">
            <div class="absolute inset-0 bg-black/50 backdrop-blur-sm transition-opacity" @click="showArticleModal = false"></div>
            
            <div class="relative bg-white dark:bg-surface-900 rounded-xl shadow-2xl w-full max-w-4xl flex flex-col overflow-hidden max-h-[85vh] border border-surface-200 dark:border-surface-700">
                <!-- Modal Header -->
                <div class="flex-none p-4 border-b border-surface-200 dark:border-surface-700 flex justify-between items-center bg-surface-50 dark:bg-surface-950 z-10">
                    <div class="flex items-center gap-2 max-w-[80%]">
                        <template x-if="activeArticle && activeArticle.feed && activeArticle.feed.favicon">
                             <img :src="activeArticle.feed.favicon" class="w-5 h-5 rounded-sm" alt="Icon">
                        </template>
                        <h3 class="font-bold text-lg dark:text-white truncate" x-text="activeArticle ? activeArticle.title : 'Article'"></h3>
                    </div>
                    <div class="flex items-center gap-2">
                        <a x-show="activeArticle" :href="'/articles/' + activeArticle?.id" class="text-surface-400 hover:text-surface-600 dark:hover:text-surface-200" title="Open Full Page">
                            <ion-icon name="open-outline" class="text-xl"></ion-icon>
                        </a>
                        <button @click="showArticleModal = false" class="text-surface-400 hover:text-surface-600 dark:hover:text-surface-200">
                            <ion-icon name="close" class="text-xl"></ion-icon>
                        </button>
                    </div>
                </div>

                <!-- Modal Content -->
                <div class="flex-1 overflow-y-auto min-h-0 bg-white dark:bg-surface-900 overscroll-contain focus:outline-none" x-ref="modalContent" tabindex="0">
                    <!-- Loading State -->
                    <div x-show="loadingArticle" class="flex flex-col items-center justify-center py-20">
                        <div class="animate-spin rounded-full h-10 w-10 border-4 border-surface-100 border-t-primary-600 mb-4"></div>
                        <p class="text-surface-500">Loading Article...</p>
                    </div>

                    <!-- Content Rendering -->
                    <div x-show="!loadingArticle" class="w-full">
                         <!-- Injected HTML Content from Server -->
                         <div x-html="articleContent"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout>
