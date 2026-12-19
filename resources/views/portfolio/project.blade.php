<x-layout>
    <x-slot name="title">{{ $project->t('title') }} - Detalhes do Projeto | DevLeonzera</x-slot>
    <x-slot name="description">{{ Str::limit(strip_tags($project->t('description')), 160) }}</x-slot>

    @include('sections.header')

    <main class="pt-32 pb-24 px-4 bg-deep-black min-h-screen" 
          x-data="{ 
              lightboxOpen: false, 
              activeImage: '',
              images: [
                  @if($project->image) '{{ asset('storage/' . $project->image) }}', @endif
                  @foreach($project->images as $img)
                      '{{ asset('storage/' . $img->image_path) }}',
                  @endforeach
              ],
              currentIndex: 0,
              openLightbox(src, index) {
                  this.activeImage = src;
                  this.currentIndex = index;
                  this.lightboxOpen = true;
                  document.body.classList.add('overflow-hidden');
              },
              closeLightbox() {
                  this.lightboxOpen = false;
                  document.body.classList.remove('overflow-hidden');
              },
              nextImage() {
                  if (this.images.length > 0) {
                      this.currentIndex = (this.currentIndex + 1) % this.images.length;
                      this.activeImage = this.images[this.currentIndex];
                  }
              },
              prevImage() {
                  if (this.images.length > 0) {
                      this.currentIndex = (this.currentIndex - 1 + this.images.length) % this.images.length;
                      this.activeImage = this.images[this.currentIndex];
                  }
              }
          }"
          @keydown.escape.window="closeLightbox()"
          @keydown.arrow-right.window="if(lightboxOpen) nextImage()"
          @keydown.arrow-left.window="if(lightboxOpen) prevImage()">

        <div class="container mx-auto max-w-5xl">
            <!-- Navigation Back -->
            <div class="reveal mb-8">
                <a href="{{ route('home') }}#projects" class="inline-flex items-center text-gold-accent text-xs font-bold uppercase tracking-[0.2em] hover:text-white transition-colors group">
                    <svg class="w-4 h-4 mr-2 group-hover:-translate-x-1.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    {{ __('messages.projects.back') }}
                </a>
            </div>

            <!-- Project Hero / Header -->
            <div class="reveal mb-12">
                @if(!$project->is_visible)
                    <div class="mb-6 p-3.5 rounded-xl bg-amber-500/10 border border-amber-500/20 text-amber-300 text-xs flex items-center justify-between">
                        <span>⚠️ Este projeto está <strong>oculto</strong> no portfólio público (visível apenas para administradores).</span>
                        <a href="{{ route('admin.projects.edit', $project) }}" class="underline hover:text-white font-bold ml-2">Editar no Admin</a>
                    </div>
                @endif

                <div class="flex flex-wrap items-center gap-3 mb-4">
                    <span class="text-gold-accent text-xs font-semibold tracking-[0.2em] uppercase">
                        {{ __('messages.projects.title') }}
                    </span>
                    <span class="w-1.5 h-1.5 bg-white/20 rounded-full"></span>
                    <span class="text-gray-400 text-xs uppercase tracking-widest font-mono">
                        {{ $project->slug ?: 'id-' . $project->id }}
                    </span>
                </div>

                <h1 class="text-4xl md:text-6xl font-bold text-white font-outfit leading-tight mb-6 tracking-tight">
                    {{ $project->t('title') }}
                </h1>

                <p class="text-lg md:text-xl text-gray-300 font-light leading-relaxed max-w-3xl">
                    {{ $project->t('description') }}
                </p>

                <!-- Project Action Buttons -->
                <div class="flex flex-wrap items-center gap-4 mt-8">
                    @if($project->project_link)
                        <a href="{{ $project->project_link }}" target="_blank" rel="noopener noreferrer" class="btn-premium py-3 px-8 text-xs font-bold uppercase tracking-widest flex items-center gap-2">
                            <span>{{ __('messages.projects.demo') }}</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                            </svg>
                        </a>
                    @endif

                    @if($project->github_link && !$project->is_private)
                        <a href="{{ $project->github_link }}" target="_blank" rel="noopener noreferrer" class="btn-outline-premium py-3 px-8 text-xs font-bold uppercase tracking-widest flex items-center gap-2">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/>
                            </svg>
                            <span>{{ __('messages.projects.code') }}</span>
                            @if($project->stars_count > 0)
                                <span class="ms-1 text-amber-400 font-mono text-xs flex items-center">⭐ {{ $project->stars_count }}</span>
                            @endif
                        </a>
                    @endif
                </div>
            </div>

            <!-- Tech Stack Pills -->
            <div class="reveal mb-12 p-6 bg-rich-black/50 border border-white/5 rounded-xl">
                <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-gray-500 block mb-3">
                    {{ __('messages.projects.technologies') }}
                </span>
                <div class="flex flex-wrap gap-2">
                    @if(!empty($project->technologies))
                        @foreach(is_array($project->technologies) ? $project->technologies : array_filter(array_map('trim', explode(',', $project->technologies))) as $tech)
                            <span class="text-xs uppercase tracking-wider font-mono font-bold px-3.5 py-1.5 bg-white/5 text-gray-200 rounded-lg border border-white/10">
                                {{ trim($tech) }}
                            </span>
                        @endforeach
                    @endif
                </div>
            </div>

            <!-- Main Cover Showcase -->
            @if($project->image)
                <div class="reveal mb-16 rounded-2xl overflow-hidden border border-white/10 bg-rich-black/40 group relative cursor-pointer"
                     @click="openLightbox('{{ asset('storage/' . $project->image) }}', 0)">
                    <div class="aspect-video w-full overflow-hidden">
                        <img src="{{ asset('storage/' . $project->image) }}" 
                             alt="{{ $project->t('title') }}" 
                             class="w-full h-full object-cover group-hover:scale-102 transition duration-500">
                    </div>
                    <div class="absolute inset-0 bg-gradient-to-t from-deep-black/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity flex items-end justify-between p-6">
                        <span class="text-xs text-white font-bold uppercase tracking-widest flex items-center gap-2">
                            <svg class="w-4 h-4 text-gold-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7" />
                            </svg>
                            Clique para expandir
                        </span>
                        <span class="text-xs text-gray-400">Capa do Projeto</span>
                    </div>
                </div>
            @endif

            <!-- Case Study / Detailed Content -->
            @if($project->content || $project->content_en)
                <div class="reveal mb-16 space-y-6">
                    <div class="border-b border-white/5 pb-4">
                        <h2 class="text-2xl md:text-3xl font-bold font-outfit text-white">
                            {{ __('messages.projects.details') }}
                        </h2>
                    </div>
                    <div class="text-gray-300 leading-relaxed font-light text-base md:text-lg whitespace-pre-line space-y-4">
                        {{ $project->t('content') }}
                    </div>
                </div>
            @endif

            <!-- Photos & Screenshots Gallery -->
            <div class="reveal mb-16">
                <div class="flex items-center justify-between border-b border-white/5 pb-4 mb-8">
                    <div>
                        <h2 class="text-2xl md:text-3xl font-bold font-outfit text-white">
                            {{ __('messages.projects.gallery') }}
                        </h2>
                        <p class="text-xs text-gray-400 mt-1">Capturas de tela e interfaces do sistema</p>
                    </div>
                    @if($project->images->count() > 0)
                        <span class="text-xs text-gray-500 font-mono">
                            {{ $project->images->count() + ($project->image ? 1 : 0) }} imagens
                        </span>
                    @endif
                </div>

                @if($project->images->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @php
                            $offset = $project->image ? 1 : 0;
                        @endphp
                        @foreach($project->images as $index => $photo)
                            <div class="group relative rounded-xl overflow-hidden border border-white/10 bg-rich-black/40 aspect-video cursor-pointer"
                                 @click="openLightbox('{{ asset('storage/' . $photo->image_path) }}', {{ $index + $offset }})">
                                <img src="{{ asset('storage/' . $photo->image_path) }}" 
                                     alt="Screenshot do projeto {{ $project->title }}" 
                                     class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                                
                                <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center p-4">
                                    <div class="text-center">
                                        <div class="w-10 h-10 rounded-full bg-gold-accent/20 text-gold-accent flex items-center justify-center mx-auto mb-2">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7" />
                                            </svg>
                                        </div>
                                        <span class="text-[11px] uppercase tracking-widest font-bold text-white">Ver em Tela Cheia</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="p-8 text-center rounded-xl border border-dashed border-white/10 text-gray-500 text-sm">
                        Novas capturas de tela serão adicionadas em breve.
                    </div>
                @endif
            </div>

            <!-- Bottom CTA Section -->
            <div class="reveal mt-20 pt-10 border-t border-white/5">
                <div class="glass-card p-8 md:p-12 text-center relative overflow-hidden">
                    <div class="relative z-10">
                        <h3 class="text-2xl md:text-3xl font-bold text-white mb-4 font-outfit">
                            {{ __('messages.projects.cta_title') }}
                        </h3>
                        <p class="text-gray-400 mb-8 max-w-xl mx-auto font-light">
                            {{ __('messages.projects.cta_description') }}
                        </p>
                        <div class="flex flex-wrap justify-center gap-4">
                            <a href="{{ route('home') }}#contact" class="btn-premium py-4 px-8 text-xs font-bold uppercase tracking-widest">
                                {{ __('messages.hero.cta_talk') }}
                            </a>
                            <a href="{{ route('home') }}#projects" class="btn-outline-premium py-4 px-8 text-xs font-bold uppercase tracking-widest">
                                {{ __('messages.projects.back') }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Lightbox Modal -->
        <div x-show="lightboxOpen" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-50 flex items-center justify-center bg-black/95 p-4 md:p-10 backdrop-blur-md"
             style="display: none;">
            
            <!-- Close Button -->
            <button @click="closeLightbox()" 
                    class="absolute top-6 right-6 z-50 text-gray-400 hover:text-white p-2 rounded-full bg-white/10 hover:bg-white/20 transition-colors"
                    title="Fechar (Esc)">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>

            <!-- Navigation Controls -->
            <button x-show="images.length > 1"
                    @click="prevImage()" 
                    class="absolute left-4 md:left-8 top-1/2 -translate-y-1/2 z-50 text-gray-300 hover:text-gold-accent p-3 rounded-full bg-white/5 hover:bg-white/10 border border-white/10 transition-colors"
                    title="Foto anterior (Seta esquerda)">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
            </button>

            <button x-show="images.length > 1"
                    @click="nextImage()" 
                    class="absolute right-4 md:right-8 top-1/2 -translate-y-1/2 z-50 text-gray-300 hover:text-gold-accent p-3 rounded-full bg-white/5 hover:bg-white/10 border border-white/10 transition-colors"
                    title="Próxima foto (Seta direita)">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            </button>

            <!-- Image Container -->
            <div class="relative max-w-5xl max-h-[85vh] flex flex-col items-center" @click.outside="closeLightbox()">
                <img :src="activeImage" 
                     alt="Foto em tela cheia" 
                     class="max-w-full max-h-[80vh] object-contain rounded-xl border border-white/10 shadow-2xl">
                
                <div class="mt-4 flex items-center justify-between w-full px-2 text-xs text-gray-400 font-mono">
                    <span x-text="(currentIndex + 1) + ' / ' + images.length"></span>
                    <span class="text-[10px] text-gray-500 uppercase tracking-widest">Pressione ESC para fechar ou as setas do teclado para navegar</span>
                </div>
            </div>
        </div>
    </main>

    @include('sections.footer')
</x-layout>
