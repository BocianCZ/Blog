<?php namespace Modules\Blog\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\Core\Internationalisation\Translatable;

class Tag extends Model
{
    use Translatable;

    protected $fillable = ['name', 'slug'];
    public $translatedAttributes = ['name', 'slug'];
    protected $table = 'blog__tags';

    public function posts()
    {
        return $this->belongsToMany(Post::class, 'blog__post_tag');
    }
}
