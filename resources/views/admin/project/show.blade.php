<x-admin-layout>
    <x-slot name="header">
        Detalhes do Projeto: {{ $project->title }}
    </x-slot>

    <div class="max-w-5xl space-y-8">
        <!-- Top Actions -->
        <div class="flex flex-wrap items-center justify-between gap-4">
            <a href="{{ route('admin.projects.index') }}" class="text-[10px] font-bold uppercase tracking-[0.2em] text-gray-400 hover:text-white transition-colors flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Voltar à Lista
            </a>
            <div class="flex items-center gap-3">
                <a href="{{ route('project.show', $project->slug ?: $project->id) }}" target="_blank" class="btn-outline-premium py-2 px-5 text-xs">
                    Ver no Site Público
                </a>
                <a href="{{ route('admin.projects.edit', $project) }}" class="btn-premium py-2 px-6 text-xs">
                    Editar
                </a>
                <form action="{{ route('admin.projects.destroy', $project) }}" method="POST" onsubmit="return confirm('Tem certeza que deseja excluir este projeto?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-600/20 hover:bg-red-600 text-red-400 hover:text-white px-4 py-2 rounded-xl text-xs font-bold transition-colors">
                        Excluir
                    </button>
                </form>
            </div>
        </div>

        <!-- Main Card -->
        <div class="glass-card p-10 space-y-10">
            <!-- Cover & Key Specs -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <div class="lg:col-span-2">
                    <span class="text-[10px] font-bold uppercase tracking-widest text-gold-accent block mb-2">Capa Principal</span>
                    @if($project->image)
                        <div class="rounded-2xl overflow-hidden border border-white/10 aspect-video bg-black/40">
                            <img src="{{ asset('storage/' . $project->image) }}" alt="{{ $project->title }}" class="w-full h-full object-cover">
                        </div>
                    @else
                        <div class="rounded-2xl border border-white/10 aspect-video bg-white/5 flex items-center justify-center text-gray-500">
                            Sem imagem de capa cadastrada
                        </div>
                    @endif
                </div>

                <div class="space-y-6">
                    <div class="p-6 bg-white/[0.02] border border-white/5 rounded-2xl space-y-4">
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-widest text-gray-500 block">Status no Portfólio</span>
                            <span class="inline-flex items-center gap-1.5 text-xs font-bold {{ $project->is_visible ? 'text-gold-accent' : 'text-gray-400' }}">
                                <span class="w-2 h-2 rounded-full {{ $project->is_visible ? 'bg-gold-accent' : 'bg-gray-500' }}"></span>
                                {{ $project->is_visible ? 'Visível na Vitrine' : 'Oculto do Portfólio' }}
                            </span>
                        </div>
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-widest text-gray-500 block">Slug / URL</span>
                            <span class="text-sm font-mono text-gold-accent">/projetos/{{ $project->slug ?: $project->id }}</span>
                        </div>
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-widest text-gray-500 block">Ordem</span>
                            <span class="text-sm text-white font-bold">{{ $project->order }}</span>
                        </div>
                        @if($project->github_repo_name || $project->stars_count > 0 || $project->is_private)
                            <div>
                                <span class="text-[10px] font-bold uppercase tracking-widest text-gray-500 block">Status GitHub</span>
                                <div class="flex flex-wrap items-center gap-2 mt-1">
                                    @if($project->is_private)
                                        <span class="text-[10px] font-bold uppercase px-2 py-0.5 rounded bg-amber-500/10 text-amber-400 border border-amber-500/20">🔒 Privado</span>
                                    @else
                                        <span class="text-[10px] font-bold uppercase px-2 py-0.5 rounded bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">🌐 Público</span>
                                    @endif
                                    @if($project->stars_count > 0)
                                        <span class="text-[11px] font-mono text-amber-400 font-semibold">⭐ {{ $project->stars_count }}</span>
                                    @endif
                                </div>
                            </div>
                        @endif
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-widest text-gray-500 block">Total de Fotos na Galeria</span>
                            <span class="text-sm text-white font-bold">{{ $project->images->count() }} foto(s)</span>
                        </div>
                        @if($project->project_link)
                            <div>
                                <span class="text-[10px] font-bold uppercase tracking-widest text-gray-500 block">Link Demo</span>
                                <a href="{{ $project->project_link }}" target="_blank" class="text-sm text-gold-accent hover:underline break-all">
                                    {{ $project->project_link }}
                                </a>
                            </div>
                        @endif
                        @if($project->github_link)
                            <div>
                                <span class="text-[10px] font-bold uppercase tracking-widest text-gray-500 block">Repositório GitHub</span>
                                <a href="{{ $project->github_link }}" target="_blank" class="text-sm text-gray-300 hover:text-white hover:underline break-all">
                                    {{ $project->github_link }}
                                </a>
                            </div>
                        @endif
                    </div>

                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-widest text-gray-500 block mb-2">Tecnologias</span>
                        <div class="flex flex-wrap gap-2">
                            @foreach(is_array($project->technologies) ? $project->technologies : explode(',', $project->technologies) as $tech)
                                <span class="text-[10px] uppercase font-bold px-3 py-1 bg-white/5 text-gray-300 rounded-md border border-white/10">{{ trim($tech) }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <!-- Description -->
            <div class="space-y-3 pt-6 border-t border-white/5">
                <h3 class="text-lg font-bold font-outfit text-white">Resumo / Visão Geral</h3>
                <p class="text-gray-300 leading-relaxed font-light">{{ $project->description }}</p>
                @if($project->description_en)
                    <p class="text-gray-500 text-sm italic font-light pt-2">EN: {{ $project->description_en }}</p>
                @endif
            </div>

            <!-- Detailed Content if present -->
            @if($project->content || $project->content_en)
                <div class="space-y-4 pt-6 border-t border-white/5">
                    <h3 class="text-lg font-bold font-outfit text-white">Estudo de Caso & Detalhes Técnicos</h3>
                    @if($project->content)
                        <div class="text-gray-300 leading-relaxed font-light whitespace-pre-line bg-white/[0.01] p-6 rounded-xl border border-white/5">
                            {{ $project->content }}
                        </div>
                    @endif
                    @if($project->content_en)
                        <div class="text-gray-400 text-sm italic font-light whitespace-pre-line bg-white/[0.01] p-6 rounded-xl border border-white/5">
                            <span class="text-[10px] font-bold uppercase tracking-widest text-gray-500 block mb-2">Versão em Inglês</span>
                            {{ $project->content_en }}
                        </div>
                    @endif
                </div>
            @endif

            <!-- Gallery -->
            <div class="space-y-4 pt-6 border-t border-white/5">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-bold font-outfit text-white">Galeria de Fotos do Projeto</h3>
                    <a href="{{ route('admin.projects.edit', $project) }}" class="text-xs text-gold-accent hover:underline">
                        Gerenciar Fotos
                    </a>
                </div>

                @if($project->images->count() > 0)
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                        @foreach($project->images as $photo)
                            <a href="{{ asset('storage/' . $photo->image_path) }}" target="_blank" class="group rounded-xl overflow-hidden border border-white/10 bg-white/5 aspect-video relative block">
                                <img src="{{ asset('storage/' . $photo->image_path) }}" alt="Foto do projeto" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center text-xs text-white font-bold uppercase tracking-wider">
                                    Abrir Foto
                                </div>
                            </a>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-gray-500 italic py-4">Nenhuma foto adicional cadastrada na galeria.</p>
                @endif
            </div>
        </div>
    </div>
</x-admin-layout>