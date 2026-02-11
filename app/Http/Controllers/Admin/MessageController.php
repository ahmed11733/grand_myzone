<?php

namespace App\Http\Controllers\Admin;

use App\DataTables\MessagesDataTable;
use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\Story;

class MessageController extends Controller
{
    public function index(MessagesDataTable $dataTable)
    {
        $this->authorize('viewAny', Message::class);

        return $dataTable->render('admin.messages.index');
    }

    public function destroy($id)
    {
        $this->authorize('delete', Message::class);

        $story = Message::findOrFail($id);

        $story->delete();

        return back()->with('success', __('The action ran successfully!'));
    }
}
