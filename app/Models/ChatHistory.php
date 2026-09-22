<?php

namespace App\Models;

use Database\Factories\ChatHistoryFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['session_id', 'user_message', 'assistant_message', 'context', 'model', 'response_time_ms'])]
class ChatHistory extends Model
{
    /** @use HasFactory<ChatHistoryFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'response_time_ms' => 'integer',
        ];
    }
}
