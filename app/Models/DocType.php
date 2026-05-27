<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

/**
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DocType newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DocType newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DocType query()
 * @mixin \Eloquent
 */
#[Fillable(['name', 'slug'])]
class DocType extends Model
{
    public function documents()
    {
        return Document::where('doc_type_id', $this->id)
            ->where('project_id', Session::get('current_project')["id"])
            ->where('user_id', Auth::id());
    }

    public function children()
    {
        return $this->hasMany(Document::class);
    }
}
