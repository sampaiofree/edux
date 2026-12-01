<?php
namespace App\Http\Controllers;
use App\Models\{Course,CourseMaterial,MaterialSection,SystemSetting};
use App\Support\HandlesCourseAuthorization;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Symfony\Component\Process\Exception\ProcessFailedException;
use Symfony\Component\Process\Exception\RuntimeException as ProcessException;
use Symfony\Component\Process\ExecutableFinder;
use Symfony\Component\Process\Process;
class MaterialAdminController extends Controller {
    use HandlesCourseAuthorization;
    private function authorizeCourse(Request $r, Course $c): void { $this->ensureCanManageCourse($r->user(), $c); abort_unless($r->user()->hasAdminPrivileges(),403); }
    public function index(Request $r, Course $course) { $this->authorizeCourse($r,$course); if (!MaterialSection::where('course_id',$course->id)->exists()) MaterialSection::create(['course_id'=>$course->id,'title'=>'Geral','position'=>0]); $sections=MaterialSection::where('course_id',$course->id)->with('materials')->orderBy('position')->orderBy('id')->get(); $url=SystemSetting::current()->appUrl(route('study.materials', $course, false)); return view('courses.materials',compact('course','sections','url')); }
    public function preview(Request $r, Course $course, CourseMaterial $material) { $this->authorizeCourse($r,$course); abort_unless($material->course_id===$course->id,404); abort_unless(Storage::disk('local')->exists($material->path),404); return Storage::disk('local')->response($material->path, 'apostila.pdf',['Content-Type'=>'application/pdf','Cache-Control'=>'private, no-store']); }
    public function settings(Request $r, Course $course) { $this->authorizeCourse($r,$course); $course->forceFill(['materials_public'=>$r->boolean('materials_public')])->save(); return back()->with('status','Configuração salva.'); }
    public function section(Request $r, Course $course) { $this->authorizeCourse($r,$course); $v=$r->validate(['title'=>'required|string|max:255','position'=>'required|integer|min:0','id'=>'nullable|integer']); $s=isset($v['id']) ? MaterialSection::where('course_id',$course->id)->findOrFail($v['id']) : new MaterialSection(['course_id'=>$course->id]); $s->fill(['title'=>$v['title'],'position'=>$v['position']])->save(); return back()->with('status','Seção salva.'); }
    public function deleteSection(Request $r, Course $course, MaterialSection $section) { $this->authorizeCourse($r,$course); abort_unless($section->course_id===$course->id,404); if ($section->materials()->exists()) return back()->withErrors(['section'=>'Mova ou exclua as apostilas antes de excluir a seção.']); $section->delete(); return back(); }
    public function save(Request $request, Course $course)
    {
        $this->authorizeCourse($request, $course);
        $validated = $request->validate([
            'id' => 'nullable|integer',
            'title' => 'required|string|max:255',
            'section_id' => 'required|integer',
            'position' => 'required|integer|min:0',
            'pdf' => 'nullable|file|mimes:pdf|max:20480',
            'published' => 'nullable|boolean',
        ]);

        $section = MaterialSection::where('course_id', $course->id)->findOrFail($validated['section_id']);
        $material = isset($validated['id'])
            ? CourseMaterial::where('course_id', $course->id)->findOrFail($validated['id'])
            : new CourseMaterial(['course_id' => $course->id, 'version' => 1]);
        $file = $request->file('pdf');

        if (! $material->exists && ! $file) {
            throw ValidationException::withMessages(['pdf' => 'Selecione um PDF.']);
        }

        $oldPath = $material->path;
        if ($file) {
            $material->pages = $this->pdfPageCount($file);
            $material->path = $file->store('course-materials/'.$course->system_setting_id, 'local');
            if (! $material->path) {
                throw ValidationException::withMessages(['pdf' => 'Não foi possível salvar o arquivo.']);
            }
            if ($material->exists) {
                $material->version++;
            }
        }

        $material->fill([
            'title' => $validated['title'],
            'material_section_id' => $section->id,
            'position' => $validated['position'],
            'published' => $request->boolean('published'),
        ]);

        try {
            $material->save();
        } catch (\Throwable $exception) {
            if ($material->path !== $oldPath) {
                Storage::disk('local')->delete($material->path);
            }
            throw $exception;
        }

        if ($oldPath && $oldPath !== $material->path) {
            Storage::disk('local')->delete($oldPath);
        }

        return back()->with('status', 'Apostila salva.');
    }

    private function pdfPageCount(UploadedFile $file): int
    {
        $binary = config('services.pdfinfo_path') ?: (new ExecutableFinder)->find('pdfinfo', null, [
            '/opt/homebrew/bin',
            '/usr/local/bin',
            '/opt/local/bin',
            '/usr/bin',
        ]);

        $unavailable = 'O servidor não conseguiu verificar o PDF. Tente novamente ou contate o suporte.';
        $invalid = 'PDF inválido, protegido ou ilegível.';

        if (! $binary || ! is_file($binary) || ! is_executable($binary)) {
            report(new \RuntimeException('O executável pdfinfo não está disponível.'));
            throw ValidationException::withMessages(['pdf' => $unavailable]);
        }

        $process = new Process([$binary, $file->getPathname()], null, ['LC_ALL' => 'C'], timeout: 15);
        try {
            $process->mustRun();
        } catch (ProcessException $exception) {
            if ($exception instanceof ProcessFailedException && in_array($process->getExitCode(), [1, 3], true)) {
                throw ValidationException::withMessages(['pdf' => $invalid]);
            }
            report($exception);
            throw ValidationException::withMessages(['pdf' => $unavailable]);
        }

        $output = $process->getOutput();
        if (preg_match('/^Encrypted:\h+yes\b/m', $output)
            || ! preg_match('/^Pages:\h+(\d+)/m', $output, $matches)
            || (int) $matches[1] < 1) {
            throw ValidationException::withMessages(['pdf' => $invalid]);
        }

        return (int) $matches[1];
    }

    public function delete(Request $r, Course $course, CourseMaterial $material) { $this->authorizeCourse($r,$course); abort_unless($material->course_id===$course->id,404); $path=$material->path; $material->delete(); Storage::disk('local')->delete($path); return back()->with('status','Apostila excluída.'); }
}
