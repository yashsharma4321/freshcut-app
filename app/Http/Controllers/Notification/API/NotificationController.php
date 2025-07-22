<?php

namespace App\Http\Controllers\Notification\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Notification;

class NotificationController extends Controller
{
    //

    public function store(Request $request)
{
    $request->validate([
        'personTypes' => 'array',
        'selectedPersons' => 'array',
        'title' => 'required|string|max:255',
        'message' => 'required|string',
    ]);

    Notification::create([
        'person_types' => json_encode($request->personTypes),
        'selected_persons' => json_encode($request->selectedPersons),
        'title' => $request->title,
        'message' => $request->message,
    ]);

    return response()->json(['message' => 'Notification saved successfully.']);
}
public function resendNotification($id)
{
    $notification = Notification::findOrFail($id);

    // 👇 Duplicate the notification
    $newNotification = $notification->replicate(); // clone all attributes
    $newNotification->created_at = now(); // set fresh timestamp
    $newNotification->updated_at = now();
    $newNotification->save(); // ✅ new row inserted

    // ✅ Optionally dispatch again (like sending push/email)
    // NotificationSender::dispatch($newNotification);

    return back()->with('success', 'Notification resent and stored successfully!');
}


public function deleteNotification($id)
{
    Notification::where('id', $id)->delete();

    return back()->with('success', 'Notification deleted successfully!');
}


public function showNotifications()
{
    $notifications = Notification::latest()->get();

    // 👇 Add your actual model names here
    $totalOrders = \App\Models\Order::count();

    $activePartners = \App\Models\VendorRegistration::where('status', 'active')->count();

    $inactivePartners = \App\Models\VendorRegistration::where('status', 'inactive')->count();

    $totalAdmins = \App\Models\User::where('role', 'admin')->count(); // Adjust if you're storing admins differently

    return view('freshcut.notification', compact(
        'notifications',
        'totalOrders',
        'activePartners',
        'inactivePartners',
        'totalAdmins'
    ));
}



public function getUserNotifications()
{   
     $user = auth()->user();
    $userId = $user->id; // or auth('web')->id() if needed

    $notifications = \App\Models\Notification::latest()->get()->filter(function ($notification) use ($userId) {
        $selectedPersons = json_decode($notification->selected_persons, true);

        if (!isset($selectedPersons['user'])) {
            return false;
        }

        // "all" users OR this user's ID is included
        return $selectedPersons['user'] === 'all' || in_array((string) $userId, $selectedPersons['user']);
    });

    return response()->json($notifications->values());
}


public function getpartnerNotifications()
{   
     $user = auth()->user();
    $userId = $user->id; // or auth('web')->id() if needed

    $notifications = \App\Models\Notification::latest()->get()->filter(function ($notification) use ($userId) {
        $selectedPersons = json_decode($notification->selected_persons, true);

        if (!isset($selectedPersons['partner'])) {
            return false;
        }

        // "all" users OR this user's ID is included
        return $selectedPersons['partner'] === 'all' || in_array((string) $userId, $selectedPersons['partner']);
    });

    return response()->json($notifications->values());
}


}
