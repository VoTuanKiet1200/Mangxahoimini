<?php

use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\DB;

Broadcast::routes(['middleware' => ['web', 'auth']]);

Broadcast::channel('chat.{userId}', fn($user, $userId) => (int)$user->id === (int)$userId);

Broadcast::channel('group.{groupId}', function ($user, $groupId) {
    return DB::table('thanh_vien_nhom')
        ->where('nhom_id', $groupId)
        ->where('user_id', $user->id)
        ->where('trang_thai', 'tham_gia')
        ->exists()
        ? ['id' => $user->id, 'name' => $user->name ?? $user->username]
        : false;
});
Broadcast::channel('call.{userId}', function ($user, $userId) {
    return (int) $user->id === (int) $userId;
});
