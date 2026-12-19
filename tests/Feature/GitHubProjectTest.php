<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use App\Services\GitHubService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class GitHubProjectTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    public function test_github_service_syncs_repositories(): void
    {
        Http::fake([
            'https://api.github.com/users/*/repos*' => Http::response([
                [
                    'id' => 999111,
                    'name' => 'super-saas-tool',
                    'full_name' => 'dev-leonzera/super-saas-tool',
                    'html_url' => 'https://github.com/dev-leonzera/super-saas-tool',
                    'description' => 'A powerful SaaS tool built with Laravel',
                    'fork' => false,
                    'private' => false,
                    'homepage' => 'https://supersaas.example.com',
                    'stargazers_count' => 12,
                    'forks_count' => 3,
                    'language' => 'PHP',
                    'topics' => ['laravel', 'vue', 'tailwind'],
                ],
                [
                    'id' => 999222,
                    'name' => 'api-gateway-microservice',
                    'full_name' => 'dev-leonzera/api-gateway-microservice',
                    'html_url' => 'https://github.com/dev-leonzera/api-gateway-microservice',
                    'description' => 'Fast gateway microservice',
                    'fork' => false,
                    'private' => true,
                    'homepage' => null,
                    'stargazers_count' => 5,
                    'forks_count' => 1,
                    'language' => 'Go',
                    'topics' => ['microservices'],
                ],
            ], 200),
        ]);

        $service = app(GitHubService::class);
        $result = $service->syncRepositories('dev-leonzera');

        $this->assertTrue($result['success']);
        $this->assertEquals(2, $result['imported']);

        $this->assertDatabaseHas('projects', [
            'github_repo_id' => 999111,
            'github_repo_name' => 'dev-leonzera/super-saas-tool',
            'is_private' => false,
        ]);

        $this->assertDatabaseHas('projects', [
            'github_repo_id' => 999222,
            'github_repo_name' => 'dev-leonzera/api-gateway-microservice',
            'is_private' => true,
        ]);
    }

    public function test_github_service_uses_user_repos_endpoint_when_token_is_configured(): void
    {
        config(['services.github.token' => 'ghp_mocktoken12345']);

        Http::fake([
            'https://api.github.com/user/repos*' => Http::response([
                [
                    'id' => 777111,
                    'name' => 'private-client-crm',
                    'full_name' => 'dev-leonzera/private-client-crm',
                    'html_url' => 'https://github.com/dev-leonzera/private-client-crm',
                    'description' => 'Private Client CRM',
                    'fork' => false,
                    'private' => true,
                    'homepage' => 'https://crm.example.com',
                    'stargazers_count' => 0,
                    'forks_count' => 0,
                    'language' => 'PHP',
                    'topics' => ['crm'],
                ],
            ], 200),
        ]);

        $service = app(GitHubService::class);
        $result = $service->syncRepositories();

        $this->assertTrue($result['success']);
        $this->assertEquals(1, $result['imported']);

        $this->assertDatabaseHas('projects', [
            'github_repo_id' => 777111,
            'is_private' => true,
        ]);
    }

    public function test_admin_can_trigger_sync_endpoint(): void
    {
        Http::fake([
            'https://api.github.com/users/*/repos*' => Http::response([
                [
                    'id' => 888111,
                    'name' => 'test-project',
                    'full_name' => 'dev-leonzera/test-project',
                    'html_url' => 'https://github.com/dev-leonzera/test-project',
                    'description' => 'Test project',
                    'fork' => false,
                    'homepage' => null,
                    'stargazers_count' => 2,
                    'forks_count' => 0,
                    'language' => 'JavaScript',
                    'topics' => [],
                ],
            ], 200),
        ]);

        $response = $this->actingAs($this->user)->post(route('admin.projects.sync'));

        $response->assertRedirect(route('admin.projects.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('projects', [
            'github_repo_id' => 888111,
        ]);
    }

    public function test_admin_can_toggle_visibility(): void
    {
        $project = Project::create([
            'title' => 'Projeto Teste',
            'slug' => 'projeto-teste',
            'description' => 'Descrição do projeto de teste',
            'technologies' => ['PHP', 'Laravel'],
            'order' => 1,
            'is_visible' => false,
        ]);

        $response = $this->actingAs($this->user)
            ->patchJson(route('admin.projects.toggle-visibility', $project));

        $response->assertOk();
        $response->assertJson([
            'success' => true,
            'is_visible' => true,
        ]);

        $this->assertTrue($project->fresh()->is_visible);

        // Toggle back to false
        $response2 = $this->actingAs($this->user)
            ->patchJson(route('admin.projects.toggle-visibility', $project));

        $response2->assertOk();
        $response2->assertJson([
            'success' => true,
            'is_visible' => false,
        ]);

        $this->assertFalse($project->fresh()->is_visible);
    }

    public function test_public_portfolio_only_lists_visible_projects(): void
    {
        $visibleProject = Project::create([
            'title' => 'Projeto Visível',
            'slug' => 'projeto-visivel',
            'description' => 'Este deve aparecer no site',
            'technologies' => ['PHP'],
            'order' => 1,
            'is_visible' => true,
        ]);

        $hiddenProject = Project::create([
            'title' => 'Projeto Oculto',
            'slug' => 'projeto-oculto',
            'description' => 'Este NÃO deve aparecer no site',
            'technologies' => ['Python'],
            'order' => 2,
            'is_visible' => false,
        ]);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('Projeto Visível');
        $response->assertDontSee('Projeto Oculto');
    }

    public function test_hidden_project_access_permissions(): void
    {
        $hiddenProject = Project::create([
            'title' => 'Projeto Confidencial',
            'slug' => 'projeto-confidencial',
            'description' => 'Descrição',
            'technologies' => ['PHP'],
            'order' => 1,
            'is_visible' => false,
        ]);

        // Visitante público não logado -> 404
        $publicResponse = $this->get(route('project.show', $hiddenProject->slug));
        $publicResponse->assertNotFound();

        // Admin logado -> 200 (pré-visualização)
        $adminResponse = $this->actingAs($this->user)->get(route('project.show', $hiddenProject->slug));
        $adminResponse->assertOk();
        $adminResponse->assertSee('Projeto Confidencial');
    }
}
