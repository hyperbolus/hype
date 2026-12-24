<?php

namespace App\Http\Controllers\System;

use App\Http\Controllers\Controller;
use App\Models\Social\Message;
use App\Models\System\User;
use Illuminate\Contracts\Support\Responsable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class MessageController extends Controller
{
    public function show(Request $request, User $user = null): Responsable
    {
        $id = $request->user()->id;

        abort_if($id === $user?->id, 400);

        $messages = [];

        if ($user) {
            $messages = Message::query()
                ->where($id < $user->id ? 'a' : 'b', '=', $id)
                ->where($id > $user->id ? 'a' : 'b', '=', $user->id)
                ->latest()
                ->paginate(10)
                ->setPageName('');

            Message::query()
                ->where('sender_id', $user->id)
                ->where('recipient_id', $id)
                ->update(['read_at' => now()]);
        }

        $conversations = Message::query()
            ->from('messages AS t1')
            ->whereRaw("(sender_id = {$id} OR recipient_id = {$id}) AND created_at = ( SELECT MAX(created_at) FROM messages AS t2 WHERE t1.a = t2.a AND t1.b = t2.b LIMIT 1 )")->latest()
            ->with(['sender', 'recipient'])
            ->paginate(25, ['*'], 'inbox_page')
            ->withPath(route('inbox.index'));

        $unread = [];

        foreach ($conversations->items() as $convo) $unread[] = $convo->id;

        $unread = Message::query()
            ->where('recipient_id', $id)
            ->whereNull('read_at')
            ->whereIn('id', $unread)
            ->get()
            ->keyBy('id');

        return page('Chat', [
            'conversations' => fn () => $conversations,
            'unread' => fn () => $unread,
            'messages' => fn () => $messages,
            'recipient' => fn () => $user?->withBlocks(),
        ])->meta($user ? 'Conversation with ' . $user->name : 'Messages', 'Chat with other users on Hyperbolus')
            ->breadcrumbs($user ? [crumb('Inbox', route('inbox.index'))] : []);
    }

    /**
     * @throws ValidationException
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->input(), [
            'recipient_id' => 'required|exists:users,id|not_in:'.$request->user()->id,
            'body' => ['required'],
        ]);

        $validator->setAttributeNames([
            'recipient_id' => 'recipient',
            'body' => 'message',
        ]);

        $validator->validate();

        abort_if($request->user()->isBlockedBy($request->integer('recipient_id')), 403, 'user has blocked you');

        abort_if($request->user()->id === $request->integer('recipient_id'), 400);

        $msg = new Message();
        $msg->sender_id = $request->user()->id;
        $msg->recipient_id = $request->integer('recipient_id');
        $msg->body = $request->string('body');
        $msg->save();

        event(new \App\Events\MessageSent($request->integer('recipient_id'), $msg));
        event(new \App\Events\MessageSent($request->user()->id, $msg));

        return response('', 200);
    }

    public function update(Request $request, Message $message)
    {
        //
    }

    public function destroy(Request $request, Message $message)
    {
        abort_if($message->sender_id !== $request->user()->id, 403);

        $message->delete();

        return response('', 200);
    }
}
