<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FormField extends Model
{
    use HasFactory;

    protected $fillable = ['form_template_id', 'label', 'name', 'type', 'is_required', 'validation_rules', 'sort_order', 'parent_field_id', 'parent_field_value'];

    public function template()
    {
        return $this->belongsTo(FormTemplate::class, 'form_template_id');
    }

    public function options()
    {
        return $this->hasMany(FieldOption::class);
    }
}
