<?php
namespace App\Http\Controllers;
use App\Models\{Course,CourseMaterial,MaterialSection,MaterialProgress,SystemSetting,Enrollment};
use App\Enums\EnrollmentAccessStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
class StudyController extends Controller {
    private function enrolled(Request $r, Course $c): bool { $u=$r->user(); if (!$u || !$u->isStudent() || (int)$u->system_setting_id !== (int)$c->system_setting_id) return false; $e=Enrollment::where('course_id',$c->id)->where('user_id',$u->id)->first(); return $e && ($e->manual_override || $e->access_status === EnrollmentAccessStatus::ACTIVE); }
    private function access(Request $r, Course $c): void { abort_unless(SystemSetting::currentId() && (int)SystemSetting::currentId()===(int)$c->system_setting_id,404); abort_unless(($c->status==='published' && $c->materials_public) || $this->enrolled($r,$c),403); }
    private function material(Course $c, CourseMaterial $m): void { abort_unless($m->course_id===$c->id && $m->published,404); }
    private function progress(Request $request, CourseMaterial $material): array
    {
        $key = 'material_progress.'.$material->course_id.'.'.$material->id.'.'.$material->version;
        $session = $request->session()->get($key);
        $empty = ['last_page' => 1, 'max_page' => 0, 'time' => 0];

        if (! $request->user()) {
            return $session ?? $empty;
        }

        $identity = [
            'user_id' => $request->user()->id,
            'course_material_id' => $material->id,
            'version' => $material->version,
        ];
        $progress = MaterialProgress::where($identity)->first();
        $time = $progress?->updated_at?->timestamp ?? 0;

        if ($session) {
            $sessionTime = $session['time'] ?? 0;
            $progress = MaterialProgress::updateOrCreate($identity, [
                'last_page' => ! $progress || $sessionTime > $time ? $session['last_page'] : $progress->last_page,
                'max_page' => max($session['max_page'], $progress?->max_page ?? 0),
            ]);
            $time = max($time, $sessionTime);
            $request->session()->forget($key);
        }

        return $progress ? [
            'last_page' => $progress->last_page,
            'max_page' => $progress->max_page,
            'time' => $time,
        ] : $empty;
    }

    public function lessons(Request $r, Course $course) { abort_unless($this->enrolled($r,$course),403,'Faça login e matricule-se para acessar as aulas.'); $lesson=$course->nextLessonFor($r->user()) ?? $course->lessons()->orderBy('modules.position')->orderBy('lessons.position')->first(); return $lesson ? redirect()->route('learning.courses.lessons.show',[$course,$lesson]) : redirect()->route('study.home',$course)->with('status','Curso sem aulas disponíveis.'); }
    public function certificate(Request $r, Course $course) { abort_unless($this->enrolled($r,$course),403,'Faça login e matricule-se para acessar o certificado.'); $certificate=$course->certificates()->where('user_id',$r->user()->id)->first(); if ($certificate) return redirect()->route('learning.courses.certificate.show',[$course,$certificate]); if ($course->finalTest) return redirect()->route('learning.courses.final-test.intro',$course); return redirect()->route('study.home',$course)->with('status','Certificado ainda indisponível.'); }
    public function home(Request $r, Course $course) { $this->access($r,$course); return view('study.home',['course'=>$course,'enrolled'=>$this->enrolled($r,$course)]); }
    public function index(Request $request, Course $course)
    {
        $this->access($request, $course);
        $published = fn ($query) => $query->where('published', true);
        $sections = MaterialSection::where('course_id', $course->id)
            ->whereHas('materials', $published)
            ->with(['materials' => $published])
            ->orderBy('position')->orderBy('id')->get();

        $progress = [];
        $total = 0;
        $done = 0;
        $recent = null;
        foreach ($sections as $section) {
            foreach ($section->materials as $material) {
                $reading = $this->progress($request, $material);
                $progress[$material->id] = $reading;
                $total += $material->pages;
                $done += $reading['max_page'];

                if ($reading['max_page'] > 0 && $reading['max_page'] < $material->pages
                    && ($recent === null || $reading['time'] > $progress[$recent]['time'])) {
                    $recent = $material->id;
                }
            }
        }

        return view('study.materials', compact('course', 'sections', 'progress', 'total', 'done', 'recent') + [
            'enrolled' => $this->enrolled($request, $course),
        ]);
    }

    public function reader(Request $request, Course $course, CourseMaterial $material)
    {
        $this->access($request, $course);
        $this->material($course, $material);

        return view('study.reader', [
            'course' => $course,
            'material' => $material,
            'progress' => $this->progress($request, $material),
            'enrolled' => $this->enrolled($request, $course),
        ]);
    }

    public function file(Request $r, Course $course, CourseMaterial $material) { $this->access($r,$course); $this->material($course,$material); abort_unless(Storage::disk('local')->exists($material->path),404); return Storage::disk('local')->response($material->path, 'apostila.pdf',['Content-Type'=>'application/pdf','Cache-Control'=>'private, no-store']); }
    public function download(Request $r, Course $course, CourseMaterial $material) { $this->material($course,$material); abort_unless(SystemSetting::currentId() && (int)SystemSetting::currentId()===(int)$course->system_setting_id && $this->enrolled($r,$course),403); return Storage::disk('local')->download($material->path, 'apostila.pdf'); }
    public function save(Request $r, Course $course, CourseMaterial $material) { $this->access($r,$course); $this->material($course,$material); $v=$r->validate(['page'=>'required|integer|min:1|max:'.$material->pages]); $p=$this->progress($r,$material); $next=['last_page'=>(int)$v['page'],'max_page'=>max((int)$v['page'],$p['max_page'])]; if ($r->user()) MaterialProgress::updateOrCreate(['user_id'=>$r->user()->id,'course_material_id'=>$material->id,'version'=>$material->version],$next); else $r->session()->put('material_progress.'.$course->id.'.'.$material->id.'.'.$material->version,$next+['time'=>time()]); return response()->json($next); }
}
