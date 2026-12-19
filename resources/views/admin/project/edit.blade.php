<x-admin-layout>
    <x-slot name="header">
        Editar Projeto: {{ $project->title }}
    </x-slot>

    @if (session('success'))
        <div class="glass-card border-green-500/30 text-green-400 px-6 py-4 rounded-xl mb-8 flex items-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
            </svg>
            <span class="text-sm font-bold uppercase tracking-widest">{{ session('success') }}</span>
        </div>
    @endif

    <div class="max-w-4xl space-y-10">
        <div class="glass-card p-10">
            <form action="{{ route('admin.projects.update', $project) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                @csrf
                @method('PUT')

                <!-- GitHub info & Visibility status -->
                <div class="p-5 rounded-xl border border-white/10 bg-white/5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-lg bg-white/5 border border-white/10 flex items-center justify-center text-gray-300">
                            <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                                <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/>
                            </svg>
                        </div>
                        <div>
                            @if($project->github_repo_name)
                                <div class="text-xs font-bold text-white flex items-center gap-2">
                                    <span>{{ $project->github_repo_name }}</span>
                                    @if($project->stars_count > 0)
                                        <span class="text-amber-400 font-mono text-[11px] flex items-center gap-0.5">
                                            ⭐ {{ $project->stars_count }}
                                        </span>
                                    @endif
                                </div>
                                <span class="text-[11px] text-gray-400">Repositório sincronizado via GitHub API</span>
                            @else
                                <div class="text-xs font-bold text-white">Projeto Manual</div>
                                <span class="text-[11px] text-gray-400">Não vinculado diretamente a um ID do GitHub</span>
                            @endif
                        </div>
                    </div>

                    <label class="flex items-center gap-3 cursor-pointer select-none">
                        <input type="checkbox" name="is_visible" value="1" {{ old('is_visible', $project->is_visible) ? 'checked' : '' }} class="rounded border-white/20 bg-white/5 text-gold-accent focus:ring-gold-accent h-5 w-5">
                        <span class="text-xs font-bold text-white uppercase tracking-wider">Exibir no Portfólio</span>
                    </label>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <label for="title" class="form-label-premium">Título do Projeto (PT)</label>
                        <input type="text" name="title" id="title" class="form-input-premium" value="{{ old('title', $project->title) }}" placeholder="Nome do seu grande projeto" required>
                        @error('title')
                            <p class="text-red-500 text-[10px] uppercase font-bold mt-2 ml-1 tracking-widest">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="title_en" class="form-label-premium">Project Title (EN)</label>
                        <input type="text" name="title_en" id="title_en" class="form-input-premium" value="{{ old('title_en', $project->title_en) }}" placeholder="Project title in English">
                        @error('title_en')
                            <p class="text-red-500 text-[10px] uppercase font-bold mt-2 ml-1 tracking-widest">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <label for="slug" class="form-label-premium">Slug (URL amigável)</label>
                        <input type="text" name="slug" id="slug" class="form-input-premium" value="{{ old('slug', $project->slug) }}" placeholder="ex: meu-projeto">
                        <p class="text-[10px] text-gray-500 mt-1 ml-1">Utilizado na rota: /projetos/{slug}</p>
                        @error('slug')
                            <p class="text-red-500 text-[10px] uppercase font-bold mt-2 ml-1 tracking-widest">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="order" class="form-label-premium">Ordem de Exibição</label>
                        <input type="number" name="order" id="order" class="form-input-premium" value="{{ old('order', $project->order) }}" min="0" required>
                        @error('order')
                            <p class="text-red-500 text-[10px] uppercase font-bold mt-2 ml-1 tracking-widest">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <label for="description" class="form-label-premium">Resumo / Visão Geral (PT)</label>
                        <textarea name="description" id="description" rows="4" class="form-input-premium" placeholder="Breve resumo..." required>{{ old('description', $project->description) }}</textarea>
                        @error('description')
                            <p class="text-red-500 text-[10px] uppercase font-bold mt-2 ml-1 tracking-widest">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="description_en" class="form-label-premium">Summary / Overview (EN)</label>
                        <textarea name="description_en" id="description_en" rows="4" class="form-input-premium" placeholder="Short summary...">{{ old('description_en', $project->description_en) }}</textarea>
                        @error('description_en')
                            <p class="text-red-500 text-[10px] uppercase font-bold mt-2 ml-1 tracking-widest">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <label for="content" class="form-label-premium">Conteúdo Detalhado / Estudo de Caso (PT)</label>
                        <textarea name="content" id="content" rows="6" class="form-input-premium" placeholder="Detalhes de arquitetura, desafios enfrentados, decisões técnicas e impacto...">{{ old('content', $project->content) }}</textarea>
                        @error('content')
                            <p class="text-red-500 text-[10px] uppercase font-bold mt-2 ml-1 tracking-widest">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="content_en" class="form-label-premium">Detailed Content / Case Study (EN)</label>
                        <textarea name="content_en" id="content_en" rows="6" class="form-input-premium" placeholder="Architecture details, challenges faced, technical decisions and impact...">{{ old('content_en', $project->content_en) }}</textarea>
                        @error('content_en')
                            <p class="text-red-500 text-[10px] uppercase font-bold mt-2 ml-1 tracking-widest">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Capa Principal -->
                <div class="p-6 bg-white/[0.02] border border-white/5 rounded-2xl">
                    <label class="form-label-premium">Thumbnail Principal do Projeto</label>
                    @if($project->image)
                        <div class="mb-4 relative inline-block group">
                            <img src="{{ asset('storage/' . $project->image) }}" alt="{{ $project->title }}" class="h-36 w-60 object-cover rounded-xl border border-white/10 group-hover:border-gold-accent/30 transition-colors">
                            <div class="absolute inset-0 bg-black/50 rounded-xl opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                <span class="text-[10px] uppercase font-bold tracking-widest text-white">Capa Atual</span>
                            </div>
                        </div>
                    @endif

                    <label for="image" class="form-label-premium">Substituir Capa Principal</label>
                    <div class="relative group/file">
                        <input type="file" name="image" id="image" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" accept="image/*">
                        <div class="w-full bg-white/5 border border-white/5 border-dashed rounded-xl py-6 px-6 text-center group-hover/file:border-gold-accent/30 transition duration-300">
                            <div class="text-gold-accent mb-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <p class="text-xs text-gray-400">Clique para selecionar ou arraste uma nova imagem de capa</p>
                            <p class="text-[9px] text-gray-600 mt-1 uppercase">JPEG, PNG, JPG, WEBP (Máx. 4MB)</p>
                        </div>
                    </div>
                    @error('image')
                        <p class="text-red-500 text-[10px] uppercase font-bold mt-2 ml-1 tracking-widest">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Adicionar Fotos à Galeria -->
                <div class="p-6 bg-white/[0.02] border border-white/5 rounded-2xl">
                    <label for="photos" class="form-label-premium">Adicionar Fotos / Telas à Galeria</label>
                    <div class="relative group/file">
                        <input type="file" name="photos[]" id="photos" multiple class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" accept="image/*">
                        <div class="w-full bg-white/5 border border-white/5 border-dashed rounded-xl py-8 px-6 text-center group-hover/file:border-gold-accent/30 transition duration-300">
                            <div class="text-gold-accent mb-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <p class="text-xs text-gray-400">Selecione uma ou mais fotos para incluir na galeria deste projeto</p>
                            <p class="text-[9px] text-gray-600 mt-1 uppercase">JPEG, PNG, JPG, WEBP (Máx. 4MB por foto)</p>
                        </div>
                    </div>
                    @error('photos')
                        <p class="text-red-500 text-[10px] uppercase font-bold mt-2 ml-1 tracking-widest">{{ $message }}</p>
                    @enderror
                    @error('photos.*')
                        <p class="text-red-500 text-[10px] uppercase font-bold mt-2 ml-1 tracking-widest">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <label for="project_link" class="form-label-premium">Link da Demo (URL)</label>
                        <input type="url" name="project_link" id="project_link" class="form-input-premium" value="{{ old('project_link', $project->project_link) }}" placeholder="https://demo.meuprojeto.com">
                        @error('project_link')
                            <p class="text-red-500 text-[10px] uppercase font-bold mt-2 ml-1 tracking-widest">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="github_link" class="form-label-premium">Link do Repositório (URL)</label>
                        <input type="url" name="github_link" id="github_link" class="form-input-premium" value="{{ old('github_link', $project->github_link) }}" placeholder="https://github.com/usuario/projeto">
                        @error('github_link')
                            <p class="text-red-500 text-[10px] uppercase font-bold mt-2 ml-1 tracking-widest">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="technologies" class="form-label-premium">Tecnologias (separadas por vírgula)</label>
                    <input type="text" name="technologies" id="technologies" class="form-input-premium" value="{{ old('technologies', is_array($project->technologies) ? implode(', ', $project->technologies) : $project->technologies) }}" placeholder="Ex: Laravel, Vue.js, MySQL" required>
                    @error('technologies')
                        <p class="text-red-500 text-[10px] uppercase font-bold mt-2 ml-1 tracking-widest">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-between pt-6 border-t border-white/5">
                    <a href="{{ route('admin.projects.index') }}" class="text-[10px] font-bold uppercase tracking-[0.2em] text-gray-500 hover:text-white transition-colors">
                        Cancelar
                    </a>
                    <div class="flex items-center gap-4">
                        <a href="{{ route('project.show', $project->slug ?: $project->id) }}" target="_blank" class="btn-outline-premium py-4 px-6 text-xs">
                            Ver no Site
                        </a>
                        <button type="submit" class="btn-premium py-4 px-10 text-xs">
                            Atualizar Projeto
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Gerenciamento da Galeria Atual de Fotos -->
        <div class="glass-card p-10">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-lg font-bold text-white font-outfit">Galeria de Fotos do Projeto</h3>
                    <p class="text-xs text-gray-400 mt-1">Total de {{ $project->images->count() }} foto(s) cadastradas</p>
                </div>
            </div>

            @if($project->images->count() > 0)
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                    @foreach($project->images as $photo)
                        <div class="relative group rounded-xl overflow-hidden border border-white/10 bg-white/5 aspect-video flex flex-col justify-between">
                            <img src="{{ asset('storage/' . $photo->image_path) }}" alt="Foto da Galeria" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                            
                            <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center p-2">
                                <form action="{{ route('admin.projects.images.destroy', $photo) }}" method="POST" onsubmit="return confirm('Tem certeza que deseja excluir esta foto da galeria?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-600/90 hover:bg-red-600 text-white p-2.5 rounded-lg text-xs font-bold transition-transform hover:scale-110 flex items-center gap-1.5 shadow-lg" title="Excluir Foto">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                        <span>Excluir</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="py-8 text-center border border-dashed border-white/10 rounded-xl">
                    <p class="text-sm text-gray-500 italic">Nenhuma foto adicional na galeria deste projeto ainda.</p>
                    <p class="text-xs text-gray-600 mt-1">Use o formulário acima para adicionar fotos e screenshots.</p>
                </div>
            @endif
        </div>
    </div>
</x-admin-layout>