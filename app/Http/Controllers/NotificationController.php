<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\FCMToken;
use App\Models\UserNotification;


class NotificationController extends Controller
{

    

    public function saveFcmToken(Request $request)
{
    $request->validate([
        'user_type' => 'required|string',
        'device_type' => 'required|string',
        'hostel_id' => 'required|string',
        'fcm_token' => 'required|string',
    ]);

    $token = FcmToken::updateOrCreate(
        ['fcm_token' => $request->fcm_token],
        [
            'user_type' => $request->user_type,
            'device_type' => $request->device_type,
            'hostel_id' => $request->hostel_id,
            'tenant_login_id' => $request->tenant_login_id
        ]
    );

    return response()->json(['status' => true, 'message' => 'Token saved successfully']);
}

  public function getNotifications(Request $request)
    {
        $request->validate([
            'fcm_token_id' => 'required|integer'
        ]);

        $notifications = UserNotification::where('fcm_token_id', $request->fcm_token_id)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'status' => true,
            'notifications' => $notifications
        ]);
    }


    public function markAsRead(Request $request)
{
    $request->validate([
        'notification_id' => 'required|integer'
    ]);

    UserNotification::where('id', $request->notification_id)->update(['is_read' => 1]);

    return response()->json(['status' => true, 'message' => 'Notification marked as read']);
}


public function getAllNotifications()
{
    $notifications = UserNotification::orderBy('created_at', 'desc')->get();

    return response()->json([
        'status' => true,
        'total' => $notifications->count(),
        'notifications' => $notifications
    ]);
}


}
