<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Document;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class DocumentTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test user can access documents page
     */
    public function test_user_can_access_documents_page(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/documents');

        $response->assertStatus(200);
        $response->assertViewIs('documents.index');
    }

    /**
     * Test user can upload document
     */
    public function test_user_can_upload_document(): void
    {
        Storage::fake('local');

        $user = User::factory()->create();
        $file = UploadedFile::fake()->create('document.pdf', 100);

        $response = $this->actingAs($user)->post('/documents/upload', [
            'document_name' => 'Test Document',
            'document_type' => 'pan',
            'file' => $file,
        ]);

        $response->assertRedirect('/documents');
        $this->assertDatabaseHas('documents', [
            'user_id' => $user->id,
            'document_name' => 'Test Document',
            'document_type' => 'pan',
        ]);
    }

    /**
     * Test user can view their documents
     */
    public function test_user_can_view_their_documents(): void
    {
        $user = User::factory()->create();

        Document::create([
            'user_id' => $user->id,
            'document_name' => 'My Resume',
            'document_type' => 'pan',
            'file_path' => 'documents/resume.pdf',
            'upload_date' => today(),
        ]);

        $response = $this->actingAs($user)->get('/documents');

        $response->assertSee('My Resume');
    }

    /**
     * Test user can delete their document
     */
    public function test_user_can_delete_their_document(): void
    {
        Storage::fake('local');

        $user = User::factory()->create();

        $document = Document::create([
            'user_id' => $user->id,
            'document_name' => 'Test Doc',
            'document_type' => 'other',
            'file_path' => 'documents/test.pdf',
            'upload_date' => today(),
        ]);

        $response = $this->actingAs($user)->delete("/documents/{$document->id}");

        $response->assertRedirect('/documents');
        $this->assertDatabaseMissing('documents', [
            'id' => $document->id,
        ]);
    }

    /**
     * Test user cannot delete another user's document
     */
    public function test_user_cannot_delete_another_users_document(): void
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();

        $document = Document::create([
            'user_id' => $user2->id,
            'document_name' => 'Test Doc',
            'document_type' => 'other',
            'file_path' => 'documents/test.pdf',
            'upload_date' => today(),
        ]);

        $response = $this->actingAs($user1)->delete("/documents/{$document->id}");

        $response->assertStatus(403);
    }

    /**
     * Test admin can view all documents
     */
    public function test_admin_can_view_all_documents(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create();

        Document::create([
            'user_id' => $user->id,
            'document_name' => 'Employee Document',
            'document_type' => 'pan',
            'file_path' => 'documents/doc.pdf',
            'upload_date' => today(),
        ]);

        $response = $this->actingAs($admin)->get('/documents/all');

        $response->assertStatus(200);
        $response->assertSee('Employee Document');
    }

    /**
     * Test employee cannot access all documents page
     */
    public function test_employee_cannot_access_all_documents_page(): void
    {
        $employee = User::factory()->create(['role' => 'employee']);

        $response = $this->actingAs($employee)->get('/documents/all');

        $response->assertStatus(403);
    }

    /**
     * Test document upload requires file
     */
    public function test_document_upload_requires_file(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/documents/upload', [
            'document_name' => 'Test Document',
            'document_type' => 'resume',
        ]);

        $response->assertSessionHasErrors(['file']);
    }

    /**
     * Test document upload validates file type
     */
    public function test_document_upload_validates_file_type(): void
    {
        Storage::fake('local');

        $user = User::factory()->create();
        $file = UploadedFile::fake()->create('document.exe', 100);

        $response = $this->actingAs($user)->post('/documents/upload', [
            'document_name' => 'Test Document',
            'document_type' => 'resume',
            'file' => $file,
        ]);

        $response->assertSessionHasErrors(['file']);
    }

    /**
     * Test document upload validates file size
     */
    public function test_document_upload_validates_file_size(): void
    {
        Storage::fake('local');

        $user = User::factory()->create();
        $file = UploadedFile::fake()->create('document.pdf', 15000); // 15MB

        $response = $this->actingAs($user)->post('/documents/upload', [
            'document_name' => 'Test Document',
            'document_type' => 'resume',
            'file' => $file,
        ]);

        $response->assertSessionHasErrors(['file']);
    }
}
