<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AiInquiry extends Model
{
    use HasFactory;

    protected $table = 'ai_inquiries';

    protected $fillable = [
        'needs_help',
        'service',
        'contact_method',
        'contact_value',
        'user_note',
        'user_message',
        'ip_address',
        'user_agent',
        'status',
    ];

    protected $casts = [
        'needs_help' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
