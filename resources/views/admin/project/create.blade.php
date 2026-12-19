<x-admin-layout>
    <x-slot name="header">
        Novo Projeto
    </x-slot>

    <div class="max-w-4xl">
        <div class="glass-card p-10">
            <form action="{{ route('admin.projects.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                @csrf

                <!-- Visibility status -->
                <div class="p-5 rounded-xl border border-white/10 bg-white/5 flex items-center justify-between">
                    <div>
                        <div class="text-xs font-bold text-white">Exibição na Vitrine</div>
                        <span class="text-[11px] text-gray-400">Defina se este projeto já deve aparecer no portfólio público após ser salvo.</span>
                    </div>
                    <label class="flex items-center gap-3 cursor-pointer select-none">
                        <input type="checkbox" name="is_visible" value="1" {{ old('is_visible', '1') ? 'checked' : '' }} class="rounded border-white/20 bg-white/5 text-gold-accent focus:ring-gold-accent h-5 w-5">
                        <span class="text-xs font-bold text-white uppercase tracking-wider">Exibir no Portfólio</span>
                    </label>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <label for="title" class="form-label-premium">Título do Projeto (PT)</label>
                        <input type="text" name="title" id="title" class="form-input-premium" value="{{ old('title') }}" placeholder="Nome do seu grande projeto" required>
                        @error('title')
                            <p class="text-red-500 text-[10px] uppercase font-bold mt-2 ml-1 tracking-widest">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="title_en" class="form-label-premium">Project Title (EN)</label>
                        <input type="text" name="title_en" id="title_en" class="form-input-premium" value="{{ old('title_en') }}" placeholder="Project title in English">
                        @error('title_en')
                            <p class="text-red-500 text-[10px] uppercase font-bold mt-2 ml-1 tracking-widest">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <label for="slug" class="form-label-premium">Slug (URL amigável)</label>
                        <input type="text" name="slug" id="slug" class="form-input-premium" value="{{ old('slug') }}" placeholder="ex: meu-projeto (deixe vazio para gerar do título)">
                        <p class="text-[10px] text-gray-500 mt-1 ml-1">Deixe em branco para gerar automaticamente.</p>
                        @error('slug')
                            <p class="text-red-500 text-[10px] uppercase font-bold mt-2 ml-1 tracking-widest">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="order" class="form-label-premium">Ordem de Exibição</label>
                        <input type="number" name="order" id="order" class="form-input-premium" value="{{ old('order', 0) }}" min="0" required>
                        @error('order')
                            <p class="text-red-500 text-[10px] uppercase font-bold mt-2 ml-1 tracking-widest">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <label for="description" class="form-label-premium">Resumo / Visão Geral (PT)</label>
                        <textarea name="description" id="description" rows="4" class="form-input-premium" placeholder="Breve resumo que aparece no card do projeto..." required>{{ old('description') }}</textarea>
                        @error('description')
                            <p class="text-red-500 text-[10px] uppercase font-bold mt-2 ml-1 tracking-widest">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="description_en" class="form-label-premium">Summary / Overview (EN)</label>
                        <textarea name="description_en" id="description_en" rows="4" class="form-input-premium" placeholder="Short summary displayed on the project card...">{{ old('description_en') }}</textarea>
                        @error('description_en')
                            <p class="text-red-500 text-[10px] uppercase font-bold mt-2 ml-1 tracking-widest">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <label for="content" class="form-label-premium">Conteúdo Detalhado / Estudo de Caso (PT)</label>
                        <textarea name="content" id="content" rows="6" class="form-input-premium" placeholder="Detalhes de arquitetura, desafios enfrentados, decisões técnicas e impacto...">{{ old('content') }}</textarea>
                        @error('content')
                            <p class="text-red-500 text-[10px] uppercase font-bold mt-2 ml-1 tracking-widest">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="content_en" class="form-label-premium">Detailed Content / Case Study (EN)</label>
                        <textarea name="content_en" id="content_en" rows="6" class="form-input-premium" placeholder="Architecture details, challenges faced, technical decisions and impact...">{{ old('content_en') }}</textarea>
                        @error('content_en')
                            <p class="text-red-500 text-[10px] uppercase font-bold mt-2 ml-1 tracking-widest">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Capa Principal -->
                <div>
                    <label for="image" class="form-label-premium">Capa Principal (Thumbnail)</label>
                    <div class="relative group/file">
                        <input type="file" name="image" id="image" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" accept="image/*">
                        <div class="w-full bg-white/5 border border-white/5 border-dashed rounded-xl py-6 px-6 text-center group-hover/file:border-gold-accent/30 transition duration-300">
                            <div class="text-gold-accent mb-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <p class="text-xs text-gray-400">Clique ou arraste a capa principal do projeto</p>
                            <p class="text-[9px] text-gray-600 mt-1 uppercase">JPEG, PNG, JPG, WEBP (Máx. 4MB)</p>
                        </div>
                    </div>
                    @error('image')
                        <p class="text-red-500 text-[10px] uppercase font-bold mt-2 ml-1 tracking-widest">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Galeria de Fotos -->
                <div>
                    <label for="photos" class="form-label-premium">Fotos da Galeria / Telas do Projeto (Múltiplas)</label>
                    <div class="relative group/file">
                        <input type="file" name="photos[]" id="photos" multiple class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" accept="image/*">
                        <div class="w-full bg-white/5 border border-white/5 border-dashed rounded-xl py-8 px-6 text-center group-hover/file:border-gold-accent/30 transition duration-300">
                            <div class="text-gold-accent mb-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                </svg>
                            </div>
                            <p class="text-xs text-gray-400">Selecione uma ou mais fotos para a galeria do projeto</p>
                            <p class="text-[9px] text-gray-600 mt-1 uppercase">Pressione CTRL ou SHIFT para selecionar várias fotos (Máx. 4MB cada)</p>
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
                        <input type="url" name="project_link" id="project_link" class="form-input-premium" value="{{ old('project_link') }}" placeholder="https://demo.meuprojeto.com">
                        @error('project_link')
                            <p class="text-red-500 text-[10px] uppercase font-bold mt-2 ml-1 tracking-widest">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="github_link" class="form-label-premium">Link do Repositório (URL)</label>
                        <input type="url" name="github_link" id="github_link" class="form-input-premium" value="{{ old('github_link') }}" placeholder="https://github.com/usuario/projeto">
                        @error('github_link')
                            <p class="text-red-500 text-[10px] uppercase font-bold mt-2 ml-1 tracking-widest">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="technologies" class="form-label-premium">Tecnologias (separadas por vírgula)</label>
                    <input type="text" name="technologies" id="technologies" class="form-input-premium" value="{{ old('technologies') }}" placeholder="Ex: Laravel, Vue.js, MySQL, Docker" required>
                    @error('technologies')
                        <p class="text-red-500 text-[10px] uppercase font-bold mt-2 ml-1 tracking-widest">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-between pt-6 border-t border-white/5">
                    <a href="{{ route('admin.projects.index') }}" class="text-[10px] font-bold uppercase tracking-[0.2em] text-gray-500 hover:text-white transition-colors">
                        Cancelar
                    </a>
                    <button type="submit" class="btn-premium py-4 px-10 text-xs">
                        Salvar Projeto
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-admin-layout>