<?php
namespace Tests\Feature;
use App\Enums\EnrollmentAccessStatus;
use App\Models\{Course,CourseMaterial,MaterialSection,Enrollment,MaterialProgress};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
class CourseMaterialsTest extends TestCase {
 use RefreshDatabase;
 private function material(): array { $admin=$this->defaultTenantAdmin(); $c=Course::create(['owner_id'=>$admin->id,'system_setting_id'=>$admin->system_setting_id,'title'=>'Curso','slug'=>'apostilas-teste','status'=>'published','materials_public'=>true]); $c->forceFill(['materials_public'=>true])->save(); $s=MaterialSection::create(['course_id'=>$c->id,'title'=>'Geral']); $m=CourseMaterial::create(['course_id'=>$c->id,'material_section_id'=>$s->id,'title'=>'PDF','path'=>'test.pdf','pages'=>10,'published'=>true]); Storage::fake('local'); Storage::disk('local')->put('test.pdf','%PDF-example'); return [$admin,$c,$m]; }
 public function test_public_progress_and_download_permission(): void { [$admin,$c,$m]=$this->material(); $this->get(route('study.materials',$c))->assertOk()->assertSee('PDF'); $this->postJson(route('study.progress',[$c,$m]),['page'=>4])->assertOk()->assertJsonPath('max_page',4); $this->postJson(route('study.progress',[$c,$m]),['page'=>2])->assertJsonPath('max_page',4); $this->get(route('study.download',[$c,$m]))->assertForbidden(); $this->postJson(route('study.progress',[$c,$m]),['page'=>11])->assertUnprocessable(); $student=$this->createStudentForTenant($admin); Enrollment::create(['system_setting_id'=>$admin->system_setting_id,'user_id'=>$student->id,'course_id'=>$c->id,'access_status'=>EnrollmentAccessStatus::ACTIVE->value]); $this->actingAs($student)->get(route('study.materials',$c))->assertOk(); $this->assertDatabaseHas('material_progress',['user_id'=>$student->id,'course_material_id'=>$m->id,'last_page'=>2,'max_page'=>4]); $this->get(route('study.download',[$c,$m]))->assertOk(); }
 public function test_private_and_draft_material_are_not_public(): void { [$admin,$c,$m]=$this->material(); $c->forceFill(['materials_public'=>false])->save(); $this->get(route('study.materials',$c))->assertForbidden(); $c->forceFill(['materials_public'=>true])->save(); $m->update(['published'=>false]); $this->get(route('study.file',[$c,$m]))->assertNotFound(); }
}
