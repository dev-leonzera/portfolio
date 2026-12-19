<?php

namespace App\Services;

use App\Models\Project;
use Exception;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class GitHubService
{
    /**
     * GitHub API Base URL
     */
    protected string $baseUrl = 'https://api.github.com';

    /**
     * Obter o nome de usuário configurado
     */
    public function getUsername(): string
    {
        return (string) config('services.github.username', 'dev-leonzera');
    }

    /**
     * Obter o token de autenticação (opcional)
     */
    public function getToken(): ?string
    {
        $token = config('services.github.token');
        return !empty($token) ? $token : null;
    }

    /**
     * Buscar repositórios do usuário no GitHub
     *
     * @param string|null $username
     * @return array
     * @throws Exception
     */
    public function fetchRepositories(?string $username = null): array
    {
        $user = $username ?: $this->getUsername();
        $token = $this->getToken();

        $headers = [
            'User-Agent' => 'Laravel-Portfolio-devleonzera',
            'Accept' => 'application/vnd.github+json',
        ];

        if ($token) {
            $headers['Authorization'] = 'Bearer ' . $token;
        }

        $endpoint = $token 
            ? "{$this->baseUrl}/user/repos" 
            : "{$this->baseUrl}/users/{$user}/repos";

        $params = [
            'per_page' => 100,
            'sort' => 'pushed',
            'direction' => 'desc',
        ];

        if ($token) {
            $params['visibility'] = 'all';
            $params['affiliation'] = 'owner';
        }

        try {
            $response = Http::withHeaders($headers)
                ->timeout(15)
                ->get($endpoint, $params);

            if ($response->failed()) {
                $status = $response->status();
                $body = $response->json();
                $message = $body['message'] ?? 'Erro desconhecido ao consultar a API do GitHub.';

                Log::error("GitHub API error [{$status}]: {$message}", ['response' => $body]);

                if ($status === 403 && str_contains($message, 'rate limit')) {
                    throw new Exception("Limite de requisições da API do GitHub excedido. Configure um GITHUB_TOKEN no arquivo .env para aumentar o limite.");
                }

                if ($status === 404) {
                    throw new Exception("Usuário '{$user}' não encontrado no GitHub.");
                }

                throw new Exception("Falha na API do GitHub: {$message} (Status {$status})");
            }

            $data = $response->json();
            if (!is_array($data)) {
                throw new Exception('Resposta inválida da API do GitHub.');
            }

            return $data;
        } catch (Exception $e) {
            Log::error("GitHubService Exception: " . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Sincroniza os repositórios do GitHub com a tabela projects
     *
     * @param string|null $username
     * @return array
     */
    public function syncRepositories(?string $username = null): array
    {
        $repos = $this->fetchRepositories($username);

        $imported = 0;
        $updated = 0;
        $total = count($repos);

        foreach ($repos as $repo) {
            $repoId = $repo['id'];
            $repoName = $repo['name'];
            $fullName = $repo['full_name'] ?? $repoName;
            $htmlUrl = $repo['html_url'];
            $homepage = !empty($repo['homepage']) ? $repo['homepage'] : null;
            $description = $repo['description'] ?? '';
            $stars = (int) ($repo['stargazers_count'] ?? 0);
            $forks = (int) ($repo['forks_count'] ?? 0);
            $language = $repo['language'] ?? null;
            $topics = $repo['topics'] ?? [];

            // Monta lista de tecnologias a partir da linguagem e dos tópicos
            $techList = [];
            if ($language) {
                $techList[] = $language;
            }
            if (is_array($topics)) {
                foreach ($topics as $topic) {
                    $formattedTopic = Str::title(str_replace('-', ' ', $topic));
                    if (!in_array($formattedTopic, $techList) && !in_array(strtolower($topic), array_map('strtolower', $techList))) {
                        $techList[] = $formattedTopic;
                    }
                }
            }
            if (empty($techList)) {
                $techList = ['Código Aberto'];
            }

            // Tenta encontrar projeto existente por github_repo_id ou github_link ou slug aproximado
            $project = Project::where('github_repo_id', $repoId)
                ->orWhere(function ($query) use ($htmlUrl) {
                    $query->whereNotNull('github_link')
                          ->where('github_link', $htmlUrl);
                })
                ->orWhere(function ($query) use ($repoName) {
                    $query->where('slug', Str::slug($repoName))
                          ->whereNull('github_repo_id');
                })
                ->first();

            $isPrivate = (bool) ($repo['private'] ?? false);

            if ($project) {
                // Atualiza dados sincronizados preservando edições manuais
                $project->github_repo_id = $repoId;
                $project->github_repo_name = $fullName;
                $project->is_private = $isPrivate;
                $project->stars_count = $stars;
                $project->forks_count = $forks;

                if (empty($project->github_link)) {
                    $project->github_link = $htmlUrl;
                }
                if (empty($project->project_link) && $homepage) {
                    $project->project_link = $homepage;
                }
                if (empty($project->description) && $description) {
                    $project->description = $description;
                }
                if (empty($project->technologies)) {
                    $project->technologies = $techList;
                }

                $project->save();
                $updated++;
            } else {
                // Criação de novo projeto importado
                $baseSlug = Str::slug($repoName);
                $slug = $baseSlug ?: 'projeto-' . $repoId;
                $counter = 1;
                while (Project::where('slug', $slug)->exists()) {
                    $slug = $baseSlug . '-' . $counter++;
                }

                // Título formatado legível
                $title = Str::headline($repoName);

                Project::create([
                    'github_repo_id' => $repoId,
                    'github_repo_name' => $fullName,
                    'title' => $title,
                    'slug' => $slug,
                    'description' => $description ?: 'Projeto desenvolvido no GitHub.',
                    'github_link' => $htmlUrl,
                    'project_link' => $homepage,
                    'technologies' => $techList,
                    'is_private' => $isPrivate,
                    'is_visible' => false, // Novo repositório importado começa como oculto para seleção
                    'order' => 0,
                    'stars_count' => $stars,
                    'forks_count' => $forks,
                ]);

                $imported++;
            }
        }

        return [
            'success' => true,
            'imported' => $imported,
            'updated' => $updated,
            'total' => $total,
            'message' => "Sincronização concluída com sucesso! {$imported} novos repositórios importados e {$updated} atualizados.",
        ];
    }
}
