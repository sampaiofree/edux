<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSystemSetting;
use App\Support\CityCampaignCache;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Course extends Model
{
    use BelongsToSystemSetting;
    use HasFactory;

    public const SUPPORT_WHATSAPP_MODE_ALL = 'all';

    public const SUPPORT_WHATSAPP_MODE_SPECIFIC = 'specific';

    public const ACCESS_MODE_PAID = 'paid';

    public const ACCESS_MODE_FREE = 'free';

    protected static function booted(): void
    {
        static::saved(static fn () => CityCampaignCache::bumpCourses());
        static::deleted(static fn () => CityCampaignCache::bumpCourses());
    }

    protected $fillable = [
        'system_setting_id',
        'owner_id',
        'title',
        'slug',
        'summary',
        'description',
        'atuacao',
        'oquefaz',
        'cover_image_path',
        'promo_video_url',
        'status',
        'duration_minutes',
        'published_at',
        'kavoo_id',
        'support_whatsapp_mode',
        'support_whatsapp_number_id',
        'is_global',
        'access_mode',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'certificate_price' => 'decimal:2',
            'kavoo_id' => 'integer',
            'support_whatsapp_number_id' => 'integer',
            'is_global' => 'boolean',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * @return list<string>
     */
    public static function accessModeValues(): array
    {
        return [
            self::ACCESS_MODE_PAID,
            self::ACCESS_MODE_FREE,
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function accessModeOptions(): array
    {
        return [
            self::ACCESS_MODE_PAID => 'Pago',
            self::ACCESS_MODE_FREE => 'Gratuito',
        ];
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    protected function resolveSystemSettingIdForNewRecord(): ?int
    {
        if ($this->owner_id) {
            return User::withoutGlobalScopes()
                ->whereKey($this->owner_id)
                ->value('system_setting_id');
        }

        return SystemSetting::currentId();
    }

    public function modules(): HasMany
    {
        return $this->hasMany(Module::class)->orderBy('position');
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function students(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'enrollments');
    }

    public function lessons(): HasManyThrough
    {
        return $this->hasManyThrough(Lesson::class, Module::class);
    }

    public function finalTest(): HasOne
    {
        return $this->hasOne(FinalTest::class);
    }

    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class);
    }

    public function certificateBranding(): HasOne
    {
        return $this->hasOne(CertificateBranding::class);
    }

    public function certificatePayments(): HasMany
    {
        return $this->hasMany(CertificatePayment::class);
    }

    public function kavooRecords(): HasMany
    {
        return $this->hasMany(Kavoo::class, 'item_product_id', 'kavoo_id');
    }

    public function checkouts(): HasMany
    {
        return $this->hasMany(CourseCheckout::class);
    }

    public function studyCheckoutPrices(): \Illuminate\Support\Collection
    {
        if ($this->status !== 'published') {
            return collect();
        }

        return $this->checkouts()
            ->where('is_active', true)
            ->orderBy('price')
            ->get(['checkout_url', 'price'])
            ->filter(function (CourseCheckout $checkout): bool {
                $url = trim((string) $checkout->checkout_url);

                return filter_var($url, FILTER_VALIDATE_URL) !== false
                    && in_array(strtolower(parse_url($url, PHP_URL_SCHEME) ?? ''), ['http', 'https'], true);
            })
            ->pluck('price')
            ->unique()
            ->values();
    }

    public function paymentProductMappings(): HasMany
    {
        return $this->hasMany(PaymentProductMapping::class);
    }

    public function courseWebhookIds(): HasMany
    {
        return $this->hasMany(CourseWebhookId::class)->orderBy('id');
    }

    public function supportWhatsappNumber(): BelongsTo
    {
        return $this->belongsTo(SupportWhatsappNumber::class, 'support_whatsapp_number_id');
    }

    public function nextLessonFor(User $user): ?Lesson
    {
        $completedLessonIds = $user->lessonCompletions()
            ->whereHas('lesson.module', fn ($query) => $query->where('course_id', $this->id))
            ->pluck('lesson_id')
            ->all();

        return $this->lessons()
            ->with('module')
            ->orderBy('modules.position')
            ->orderBy('lessons.position')
            ->get()
            ->first(fn (Lesson $lesson) => ! in_array($lesson->id, $completedLessonIds, true));
    }

    public function completionPercentageFor(User $user): int
    {
        $totalLessons = $this->lessons()->count();

        if ($totalLessons === 0) {
            return 0;
        }

        $completedLessons = $user->lessonCompletions()
            ->whereHas('lesson.module', fn ($query) => $query->where('course_id', $this->id))
            ->count();

        return (int) round(($completedLessons / $totalLessons) * 100);
    }

    public function coverImageUrl(): ?string
    {
        return $this->cover_image_path
            ? asset('storage/'.$this->cover_image_path)
            : null;
    }
}
