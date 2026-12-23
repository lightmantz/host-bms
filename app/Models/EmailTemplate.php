<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmailTemplate extends Model
{
    protected $fillable = ['name', 'slug', 'subject', 'body'];

    public static function forSlug(string $slug): ?self
    {
        return static::where('slug', $slug)->first();
    }

    public function render(array $vars = []): array
    {
        $subject = $this->subject;
        $body = $this->body;
        foreach ($vars as $key => $value) {
            $subject = str_replace('{{' . $key . '}}', $value, $subject);
            $body = str_replace('{{' . $key . '}}', $value, $body);
        }
        return ['subject' => $subject, 'body' => $body];
    }
}