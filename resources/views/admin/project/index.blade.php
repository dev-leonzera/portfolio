<x-admin-layout>
    <x-slot name="header">
        Projetos & Repositórios
    </x-slot>

    @if (session('success'))
        <div class="glass-card border-green-500/30 text-green-400 px-6 py-4 rounded-xl mb-6 flex items-center shadow-lg">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3 shrink-0" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
            </svg>
            <span class="text-sm font-semibold">{{ session('success') }}</span>
        </div>
    @endif

    @if (session('error'))
        <div class="glass-card border-red-500/30 text-red-400 px-6 py-4 rounded-xl mb-6 flex items-center shadow-lg">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3 shrink-0" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
            </svg>
            <span class="text-sm font-semibold">{{ session('error') }}</span>
        </div>
    @endif

    <!-- Header Actions & GitHub Account Info -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
        <div>
            <h3 class="text-2xl font-bold font-outfit text-white tracking-tight">Vitrine de Projetos</h3>
            <div class="flex items-center gap-2 mt-1">
                <span class="text-xs text-gray-400">Conta GitHub vinculada:</span>
                <a href="https://github.com/{{ $stats['github_username'] }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md bg-white/5 border border-white/10 text-xs font-mono text-gold-accent hover:text-white hover:border-gold-accent/40 transition-colors">
                    <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24">
                        <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/>
                    </svg>
                    <span>{{ '@' . $stats['github_username'] }}</span>
                </a>
            </div>
        </div>

        <div class="flex items-center gap-3" x-data="{ syncing: false }">
            <form action="{{ route('admin.projects.sync') }}" method="POST" @submit="syncing = true">
                @csrf
                <button type="submit" :disabled="syncing" class="btn-premium py-2.5 px-5 text-xs font-bold uppercase tracking-wider flex items-center gap-2 cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed shadow-md">
                    <template x-if="!syncing">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                            <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/>
                        </svg>
                    </template>
                    <template x-if="syncing">
                        <svg class="w-4 h-4 animate-spin text-white" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                        </svg>
                    </template>
                    <span x-text="syncing ? 'Sincronizando...' : 'Sincronizar do GitHub'"></span>
                </button>
            </form>

            <a href="{{ route('admin.projects.create') }}" class="btn-outline-premium py-2.5 px-4 text-xs font-bold uppercase tracking-wider text-gray-300 hover:text-white" title="Adicionar projeto manual que não esteja no GitHub">
                + Manual
            </a>
        </div>
    </div>

    <!-- Stat Counter Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
        <div class="glass-card p-5 rounded-xl border border-white/5">
            <div class="text-[11px] font-bold uppercase tracking-wider text-gray-400 mb-1">Total de Repositórios</div>
            <div class="text-3xl font-bold font-outfit text-white">{{ $stats['total'] }}</div>
            <div class="text-[11px] text-gray-500 mt-1">Sincronizados e cadastrados</div>
        </div>
        <div class="glass-card p-5 rounded-xl border border-gold-accent/20 bg-gold-accent/5">
            <div class="text-[11px] font-bold uppercase tracking-wider text-gold-accent mb-1">Exibidos no Portfólio</div>
            <div class="text-3xl font-bold font-outfit text-white">{{ $stats['visible'] }}</div>
            <div class="text-[11px] text-gray-400 mt-1">Ativos na seção pública</div>
        </div>
        <div class="glass-card p-5 rounded-xl border border-white/5">
            <div class="text-[11px] font-bold uppercase tracking-wider text-gray-400 mb-1">Ocultos / Não Selecionados</div>
            <div class="text-3xl font-bold font-outfit text-gray-400">{{ $stats['hidden'] }}</div>
            <div class="text-[11px] text-gray-500 mt-1">Disponíveis para exibição</div>
        </div>
    </div>

    <!-- Interactive Projects Table -->
    <div class="glass-card rounded-xl border border-white/10 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-white/10 bg-white/5 text-[11px] uppercase tracking-wider font-bold text-gray-400">
                        <th class="px-6 py-4 w-44">Exibir no Portfólio</th>
                        <th class="px-6 py-4">Projeto & Repositório</th>
                        <th class="px-6 py-4">Tecnologias</th>
                        <th class="px-6 py-4 w-24">Ordem</th>
                        <th class="px-6 py-4 w-28">Mídia</th>
                        <th class="px-6 py-4 text-right w-36">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5 text-sm">
                    @forelse ($projects as $project)
                        <tr class="group hover:bg-white/[0.03] transition-colors {{ $project->is_visible ? 'bg-white/[0.01]' : 'opacity-80' }}"
                            x-data="{ 
                                isVisible: {{ $project->is_visible ? 'true' : 'false' }},
                                updating: false,
                                async toggle() {
                                    if (this.updating) return;
                                    this.updating = true;
                                    try {
                                        const res = await fetch('{{ route('admin.projects.toggle-visibility', $project) }}', {
                                            method: 'PATCH',
                                            headers: {
                                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                                'Accept': 'application/json',
                                                'Content-Type': 'application/json'
                                            }
                                        });
                                        const data = await res.json();
                                        if (data.success) {
                                            this.isVisible = data.is_visible;
                                        }
                                    } catch (err) {
                                        console.error('Erro ao alternar visibilidade:', err);
                                    } finally {
                                        this.updating = false;
                                    }
                                }
                            }">
                            <!-- Toggle Visibilidade -->
                            <td class="px-6 py-4 align-middle">
                                <button type="button" 
                                        @click="toggle()" 
                                        :disabled="updating"
                                        class="flex items-center gap-2.5 text-left focus:outline-none cursor-pointer group/toggle">
                                    <div class="relative inline-flex h-6 w-11 shrink-0 rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none"
                                         :class="isVisible ? 'bg-gold-accent' : 'bg-white/10'">
                                        <span class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"
                                              :class="isVisible ? 'translate-x-5' : 'translate-x-0'"></span>
                                    </div>
                                    <span class="text-xs font-semibold tracking-wide"
                                          :class="isVisible ? 'text-gold-accent' : 'text-gray-500'"
                                          x-text="updating ? 'Salvando...' : (isVisible ? 'Visível' : 'Oculto')"></span>
                                </button>
                            </td>

                            <!-- Detalhes do Projeto / Repositório -->
                            <td class="px-6 py-4 align-middle">
                                <div class="flex items-baseline gap-2">
                                    <a href="{{ route('admin.projects.edit', $project) }}" class="font-bold text-white hover:text-gold-accent transition-colors">
                                        {{ $project->title }}
                                    </a>
                                    @if($project->is_private)
                                        <span class="text-[9px] uppercase font-bold tracking-wider px-1.5 py-0.5 rounded bg-amber-500/10 text-amber-400 border border-amber-500/20" title="Repositório privado no GitHub">
                                            🔒 Privado
                                        </span>
                                    @endif
                                    @if($project->stars_count > 0)
                                        <span class="inline-flex items-center gap-1 text-[11px] text-amber-400 font-mono font-medium" title="{{ $project->stars_count }} estrelas no GitHub">
                                            <svg class="w-3 h-3 fill-current" viewBox="0 0 20 20">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                            </svg>
                                            {{ $project->stars_count }}
                                        </span>
                                    @endif
                                </div>

                                <div class="flex flex-wrap items-center gap-2 mt-1">
                                    @if($project->github_link)
                                        <a href="{{ $project->github_link }}" target="_blank" rel="noopener noreferrer" class="text-[11px] font-mono text-gray-400 hover:text-white flex items-center gap-1">
                                            <svg class="w-3 h-3 fill-current text-gray-500" viewBox="0 0 24 24">
                                                <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/>
                                            </svg>
                                            <span>{{ $project->github_repo_name ?: Str::after($project->github_link, 'github.com/') }}</span>
                                        </a>
                                    @endif
                                    @if($project->project_link)
                                        <span class="text-gray-600">•</span>
                                        <a href="{{ $project->project_link }}" target="_blank" rel="noopener noreferrer" class="text-[11px] font-mono text-emerald-400/80 hover:text-emerald-300">
                                            Live Demo
                                        </a>
                                    @endif
                                </div>
                                <p class="text-xs text-gray-400 mt-1 line-clamp-1 font-light">{{ $project->description }}</p>
                            </td>

                            <!-- Tecnologias -->
                            <td class="px-6 py-4 align-middle">
                                <div class="flex flex-wrap gap-1 max-w-xs">
                                    @foreach(is_array($project->technologies) ? $project->technologies : explode(',', $project->technologies) as $tech)
                                        <span class="text-[10px] font-medium px-2 py-0.5 bg-white/5 text-gray-300 rounded border border-white/10">{{ trim($tech) }}</span>
                                    @endforeach
                                </div>
                            </td>

                            <!-- Ordem -->
                            <td class="px-6 py-4 align-middle">
                                <span class="text-xs font-mono px-2.5 py-1 bg-white/5 rounded border border-white/5 text-gray-400">#{{ $project->order }}</span>
                            </td>

                            <!-- Mídia / Capa -->
                            <td class="px-6 py-4 align-middle">
                                @if($project->image)
                                    <div class="relative group/thumb">
                                        <img src="{{ asset('storage/' . $project->image) }}" alt="{{ $project->title }}" class="h-10 w-16 object-cover rounded border border-white/10">
                                        @if($project->images_count > 0)
                                            <span class="absolute -top-1.5 -right-1.5 bg-gold-accent text-black text-[9px] font-bold px-1 rounded-full">+{{ $project->images_count }}</span>
                                        @endif
                                    </div>
                                @else
                                    <span class="text-[10px] text-gray-500 italic block">Sem capa</span>
                                @endif
                            </td>

                            <!-- Ações -->
                            <td class="px-6 py-4 text-right align-middle">
                                <div class="flex justify-end items-center space-x-2">
                                    @if($project->github_link)
                                        <a href="{{ $project->github_link }}" target="_blank" class="p-1.5 rounded-md hover:bg-white/10 text-gray-400 hover:text-white transition-colors" title="Ver no GitHub">
                                            <svg class="h-4 w-4 fill-current" viewBox="0 0 24 24">
                                                <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/>
                                            </svg>
                                        </a>
                                    @endif
                                    <a href="{{ route('project.show', $project->slug ?: $project->id) }}" target="_blank" class="p-1.5 rounded-md hover:bg-white/10 text-gray-400 hover:text-gold-accent transition-colors" title="Pré-visualizar no portfólio">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                        </svg>
                                    </a>
                                    <a href="{{ route('admin.projects.edit', $project) }}" class="p-1.5 rounded-md hover:bg-white/10 text-gray-400 hover:text-gold-accent transition-colors" title="Editar detalhes, capa ou fotos">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </a>
                                    <form action="{{ route('admin.projects.destroy', $project) }}" method="POST" class="inline" onsubmit="return confirm('Tem certeza que deseja remover este projeto da listagem?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 rounded-md hover:bg-white/10 text-gray-500 hover:text-red-400 transition-colors" title="Excluir">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-16 text-center">
                                <div class="max-w-md mx-auto">
                                    <div class="w-12 h-12 rounded-full bg-white/5 text-gold-accent flex items-center justify-center mx-auto mb-3">
                                        <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24">
                                            <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/>
                                        </svg>
                                    </div>
                                    <h4 class="text-base font-bold text-white mb-1">Nenhum repositório sincronizado ainda</h4>
                                    <p class="text-xs text-gray-400 mb-4">Clique no botão abaixo para buscar seus repositórios diretamente da sua conta do GitHub.</p>
                                    <form action="{{ route('admin.projects.sync') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn-premium py-2 px-5 text-xs font-bold uppercase tracking-wider">
                                            Sincronizar do GitHub Agora
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-admin-layout>