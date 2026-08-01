<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Http\Requests\SendMessageRequest;
use App\Models\Enrollment;
use App\Models\Message;
use App\Models\TeachingAssignment;
use App\Models\User;
use App\Policies\MessagePolicy;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $messages = Message::where('recipient_id', $user->id)
            ->with('sender')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $allowedRecipients = $this->getAvailableRecipients($user);

        return view('messages.index', compact('messages', 'allowedRecipients'));
    }

    public function sent()
    {
        $user = Auth::user();

        $messages = Message::where('sender_id', $user->id)
            ->with('recipient')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $allowedRecipients = $this->getAvailableRecipients($user);

        return view('messages.sent', compact('messages', 'allowedRecipients'));
    }

    public function show(Message $message)
    {
        $user = Auth::user();

        if (! (new MessagePolicy)->view($user, $message)) {
            abort(403, 'No tiene autorización para ver este mensaje.');
        }

        if ($message->recipient_id === $user->id && $message->read_at === null) {
            $message->update(['read_at' => now()]);
        }

        return view('messages.show', compact('message'));
    }

    public function store(SendMessageRequest $request): RedirectResponse
    {
        $user = Auth::user();
        $recipient = User::findOrFail($request->input('recipient_id'));

        if (! (new MessagePolicy)->send($user, $recipient)) {
            abort(403, 'No está autorizado para enviar mensajes a este destinatario.');
        }

        Message::create([
            'sender_id' => $user->id,
            'recipient_id' => $recipient->id,
            'subject' => $request->input('subject'),
            'body' => $request->input('body'),
        ]);

        return redirect()->route('messages.sent')->with('success', 'Mensaje enviado exitosamente.');
    }

    protected function getAvailableRecipients(User $user)
    {
        if ($user->role === UserRole::ADMIN || $user->role === UserRole::RECTOR) {
            return User::where('id', '!=', $user->id)->where('active', true)->orderBy('name')->get();
        }

        if ($user->role === UserRole::STUDENT) {
            $studentParallelIds = Enrollment::where('student_id', $user->id)->where('status', 'active')->pluck('parallel_id');
            $teacherIds = TeachingAssignment::whereIn('parallel_id', $studentParallelIds)->pluck('teacher_id');

            return User::whereIn('id', $teacherIds)->where('active', true)->orderBy('name')->get();
        }

        if ($user->role === UserRole::TEACHER) {
            $teacherParallelIds = TeachingAssignment::where('teacher_id', $user->id)->pluck('parallel_id');
            $studentIds = Enrollment::whereIn('parallel_id', $teacherParallelIds)->where('status', 'active')->pluck('student_id');

            return User::whereIn('id', $studentIds)->where('active', true)->orderBy('name')->get();
        }

        return collect();
    }
}
