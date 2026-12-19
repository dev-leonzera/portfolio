<section id="projects" class="bg-deep-black py-24 md:py-32 px-4">
    <div class="container mx-auto max-w-7xl">
        <div class="reveal text-center mb-16 md:mb-24">
            <h2 class="text-gold-accent text-sm font-semibold tracking-[0.2em] uppercase mb-4">{{ __('messages.projects.title') }}</h2>
            <p class="text-4xl md:text-5xl font-bold text-white font-outfit">{{ __('messages.projects.subtitle') }}</p>
            <div class="w-12 h-1 bg-gold-accent mx-auto mt-6 rounded-full"></div>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-10">
            @forelse ($projects as $project)
                <div class="glass-card overflow-hidden group flex flex-col justify-between">
                    <div>
                        <a href="{{ route('project.show', $project->slug ?: $project->id) }}" class="block relative overflow-hidden aspect-video">
                            @if($project->image)
                                <img src="{{ asset('storage/' . $project->image) }}" alt="{{ $project->t('title') }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                            @else
                                <div class="w-full h-full bg-rich-black flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-gray-800" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                            @endif
                            <div class="absolute inset-0 bg-gradient-to-t from-deep-black via-transparent to-transparent opacity-60"></div>
                            
                            @if($project->images && $project->images->count() > 0)
                                <div class="absolute top-3 right-3 bg-black/70 backdrop-blur-sm border border-white/10 text-white text-[10px] font-bold px-2.5 py-1 rounded-full flex items-center gap-1.5 shadow-lg">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 text-gold-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <span>+{{ $project->images->count() }} {{ $project->images->count() === 1 ? 'foto' : 'fotos' }}</span>
                                </div>
                            @endif
                        </a>

                        <div class="p-8 pb-4">
                            <div class="flex items-start justify-between gap-4 mb-3">
                                <a href="{{ route('project.show', $project->slug ?: $project->id) }}" class="block flex-1">
                                    <h3 class="text-2xl font-bold text-white group-hover:text-gold-accent transition-colors">{{ $project->t('title') }}</h3>
                                </a>
                                @if($project->stars_count > 0)
                                    <span class="inline-flex items-center gap-1 text-xs text-amber-400 font-mono font-semibold bg-amber-400/10 px-2 py-0.5 rounded border border-amber-400/20 shrink-0 mt-1" title="{{ $project->stars_count }} estrelas no GitHub">
                                        <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                        </svg>
                                        <span>{{ $project->stars_count }}</span>
                                    </span>
                                @endif
                            </div>
                            <p class="text-gray-400 text-sm mb-6 leading-relaxed line-clamp-3 font-light">{{ $project->t('description') }}</p>
                            
                            <div class="flex flex-wrap gap-2 mb-6">
                                @if($project->technologies)
                                    @foreach(is_array($project->technologies) ? $project->technologies : explode(',', $project->technologies) as $tech)
                                        <span class="text-[10px] uppercase tracking-widest font-bold px-3 py-1 bg-white/5 text-gray-300 rounded-md border border-white/10">{{ trim($tech) }}</span>
                                    @endforeach
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="p-8 pt-0 flex items-center justify-between border-t border-white/5 mt-4 pt-6">
                        <a href="{{ route('project.show', $project->slug ?: $project->id) }}" class="text-gold-accent hover:text-white transition-colors text-xs font-bold uppercase tracking-widest flex items-center group/btn">
                            <span>{{ __('messages.projects.view_project') }}</span>
                            <svg class="w-4 h-4 ml-2 group-hover/btn:translate-x-1.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                            </svg>
                        </a>

                        <div class="flex items-center space-x-4">
                            @if($project->project_link)
                                <a href="{{ $project->project_link }}" target="_blank" rel="noopener noreferrer" class="text-gray-500 hover:text-gold-accent transition-colors p-1" title="{{ __('messages.projects.demo') }}">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                                    </svg>
                                </a>
                            @endif
                            @if($project->github_link && !$project->is_private)
                                <a href="{{ $project->github_link }}" target="_blank" rel="noopener noreferrer" class="text-gray-500 hover:text-white transition-colors p-1" title="{{ __('messages.projects.code') }}">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/>
                                    </svg>
                                </a>
                            @elseif($project->is_private)
                                <span class="text-gray-500 p-1 flex items-center" title="Código proprietário / Repositório privado">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                    </svg>
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-20 glass-card">
                    <p class="text-gray-500 italic">{{ __('messages.projects.empty') }}</p>
                </div>
            @endforelse
        </div>
    </div>
</section>
