<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class MaterialSection extends Model {
    protected $guarded = [];
    public function materials() { return $this->hasMany(CourseMaterial::class)->orderBy('position')->orderBy('id'); }
}
