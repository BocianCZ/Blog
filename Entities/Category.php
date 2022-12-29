<?php namespace Modules\Blog\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Core\Internationalisation\Translatable;

/**
 * Class Category
 * @property string $name
 * @property string $slug
 * @property string $description
 */
class Category extends Model
{
    use Translatable;

    public $translatedAttributes = ['name', 'slug', 'description'];
    protected $fillable = ['name', 'slug', 'description'];
    protected $table = 'blog__categories';

    public function posts()
    {
        return $this->hasMany(Post::class);
    }

    public function activePosts(): HasMany
    {
        return $this->posts()->where('status', '=', Status::PUBLISHED);
    }
}
